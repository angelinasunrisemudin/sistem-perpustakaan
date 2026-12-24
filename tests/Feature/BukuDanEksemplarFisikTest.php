<?php

use App\Models\Author;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\User;
use Database\Seeders\AuthorSeeder;
use Database\Seeders\BookCopySeeder;
use Database\Seeders\BookSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\PublisherSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function createBookDependencies(): array
{
    $category = Category::create(['name' => 'Teknologi Informasi', 'slug' => 'teknologi-informasi']);
    $author = Author::create(['name' => 'Robert C. Martin']);
    $publisher = Publisher::create(['name' => 'Penerbit Informatika']);

    return compact('category', 'author', 'publisher');
}

test('admin can access books and book copies routes and sees sidebar menus', function () {
    $admin = User::factory()->create(['role' => 'Admin']);

    $this->actingAs($admin)
        ->get(route('books.index'))
        ->assertOk()
        ->assertSee(route('books.index'))
        ->assertSee(route('book-copies.index'));

    $this->actingAs($admin)
        ->get(route('book-copies.index'))
        ->assertOk();
});

test('anggota receives 403 on all books and book copies routes and does not see sidebar menus', function () {
    $anggota = User::factory()->create(['role' => 'Anggota']);
    $deps = createBookDependencies();
    $book = Book::create([
        'category_id' => $deps['category']->id,
        'author_id' => $deps['author']->id,
        'publisher_id' => $deps['publisher']->id,
        'title' => 'Clean Code',
        'slug' => 'clean-code',
        'language' => 'Inggris',
    ]);
    $copy = BookCopy::create([
        'book_id' => $book->id,
        'inventory_code' => 'INV-2026-0001',
        'condition' => 'good',
        'status' => 'available',
    ]);

    $this->actingAs($anggota)
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertDontSee(route('books.index'))
        ->assertDontSee(route('book-copies.index'));

    $forbiddenGets = [
        route('books.index'),
        route('books.create'),
        route('books.show', $book),
        route('books.edit', $book),
        route('book-copies.index'),
        route('book-copies.create'),
        route('book-copies.show', $copy),
        route('book-copies.edit', $copy),
    ];

    foreach ($forbiddenGets as $url) {
        $this->actingAs($anggota)->get($url)->assertForbidden();
    }

    $this->actingAs($anggota)->post(route('books.store'), [])->assertForbidden();
    $this->actingAs($anggota)->put(route('books.update', $book), [])->assertForbidden();
    $this->actingAs($anggota)->delete(route('books.destroy', $book))->assertForbidden();

    $this->actingAs($anggota)->post(route('book-copies.store'), [])->assertForbidden();
    $this->actingAs($anggota)->put(route('book-copies.update', $copy), [])->assertForbidden();
    $this->actingAs($anggota)->delete(route('book-copies.destroy', $copy))->assertForbidden();
});

test('admin can perform full crud and cover upload lifecycle on books', function () {
    Storage::fake('public');
    $admin = User::factory()->create(['role' => 'Admin']);
    $deps = createBookDependencies();

    // Validation failure
    $this->actingAs($admin)
        ->from(route('books.create'))
        ->post(route('books.store'), ['title' => ''])
        ->assertRedirect(route('books.create'))
        ->assertSessionHasErrors(['title', 'category_id', 'author_id', 'publisher_id']);

    // Create with cover image
    $cover1 = UploadedFile::fake()->image('cover1.jpg', 300, 400);

    $this->actingAs($admin)
        ->post(route('books.store'), [
            'title' => 'Clean Code',
            'category_id' => $deps['category']->id,
            'author_id' => $deps['author']->id,
            'publisher_id' => $deps['publisher']->id,
            'isbn' => '978-0-13-235088-4',
            'publication_year' => 2008,
            'pages' => 464,
            'language' => 'Inggris',
            'shelf_location' => 'RAK-T1',
            'synopsis' => 'Panduan menulis kode bersih.',
            'cover_image' => $cover1,
        ])
        ->assertRedirect(route('books.index'))
        ->assertSessionHas('success');

    $book = Book::where('slug', 'clean-code')->firstOrFail();
    expect($book->cover_image)->not->toBeNull();
    Storage::disk('public')->assertExists($book->cover_image);

    // Duplicate ISBN rejected
    $this->actingAs($admin)
        ->from(route('books.create'))
        ->post(route('books.store'), [
            'title' => 'Clean Code Edisi 2',
            'category_id' => $deps['category']->id,
            'author_id' => $deps['author']->id,
            'publisher_id' => $deps['publisher']->id,
            'isbn' => '978-0-13-235088-4',
            'language' => 'Inggris',
        ])
        ->assertSessionHasErrors('isbn');

    // Show partial HTML
    $this->actingAs($admin)
        ->get(route('books.show', $book))
        ->assertOk()
        ->assertSee('Clean Code')
        ->assertSee('978-0-13-235088-4');

    // Update with new cover image deletes old cover
    $oldCover = $book->cover_image;
    $cover2 = UploadedFile::fake()->image('cover2.png', 300, 400);

    $this->actingAs($admin)
        ->put(route('books.update', $book), [
            'title' => 'Clean Code Updated',
            'category_id' => $deps['category']->id,
            'author_id' => $deps['author']->id,
            'publisher_id' => $deps['publisher']->id,
            'isbn' => '978-0-13-235088-4',
            'publication_year' => 2009,
            'pages' => 470,
            'language' => 'Indonesia',
            'shelf_location' => 'RAK-T2',
            'cover_image' => $cover2,
        ])
        ->assertRedirect(route('books.index'))
        ->assertSessionHas('success');

    $book->refresh();
    expect($book->slug)->toBe('clean-code-updated');
    expect($book->cover_image)->not->toBe($oldCover);
    Storage::disk('public')->assertMissing($oldCover);
    Storage::disk('public')->assertExists($book->cover_image);

    // Restrict delete on referenced category/author/publisher at DB level
    expect(fn () => $deps['category']->delete())->toThrow(QueryException::class);

    // Cannot delete book if it has a borrowed copy
    $borrowedCopy = BookCopy::create([
        'book_id' => $book->id,
        'inventory_code' => 'INV-2026-0001',
        'condition' => 'good',
        'status' => 'borrowed',
    ]);

    $this->actingAs($admin)
        ->from(route('books.index'))
        ->delete(route('books.destroy', $book))
        ->assertRedirect(route('books.index'))
        ->assertSessionHas('error');

    expect(Book::find($book->id))->not->toBeNull();

    // Once copy is available, deleting book cascades to copies and removes cover file
    $borrowedCopy->update(['status' => 'available']);
    $finalCover = $book->cover_image;

    $this->actingAs($admin)
        ->delete(route('books.destroy', $book))
        ->assertRedirect(route('books.index'))
        ->assertSessionHas('success');

    expect(Book::find($book->id))->toBeNull();
    expect(BookCopy::find($borrowedCopy->id))->toBeNull();
    Storage::disk('public')->assertMissing($finalCover);
});

test('admin can create single and batch book copies and respect borrowed protection', function () {
    $admin = User::factory()->create(['role' => 'Admin']);
    $deps = createBookDependencies();
    $book = Book::create([
        'category_id' => $deps['category']->id,
        'author_id' => $deps['author']->id,
        'publisher_id' => $deps['publisher']->id,
        'title' => 'Sapiens',
        'slug' => 'sapiens',
        'language' => 'Indonesia',
    ]);

    // Single create with explicit inventory code
    $this->actingAs($admin)
        ->post(route('book-copies.store'), [
            'book_id' => $book->id,
            'quantity' => 1,
            'inventory_code' => 'INV-2026-0001',
            'condition' => 'good',
            'status' => 'available',
            'acquired_date' => '2026-01-10',
        ])
        ->assertRedirect(route('book-copies.index'))
        ->assertSessionHas('success');

    // Duplicate inventory code rejected
    $this->actingAs($admin)
        ->from(route('book-copies.create'))
        ->post(route('book-copies.store'), [
            'book_id' => $book->id,
            'quantity' => 1,
            'inventory_code' => 'INV-2026-0001',
            'condition' => 'good',
            'status' => 'available',
        ])
        ->assertSessionHasErrors('inventory_code');

    // Batch create (3 units) generates sequential INV-YYYY-XXXX codes
    $this->actingAs($admin)
        ->post(route('book-copies.store'), [
            'book_id' => $book->id,
            'quantity' => 3,
            'condition' => 'good',
            'status' => 'available',
            'acquired_date' => '2026-01-15',
        ])
        ->assertRedirect(route('book-copies.index'))
        ->assertSessionHas('success');

    $year = date('Y');
    expect(BookCopy::where('book_id', $book->id)->count())->toBe(4);
    expect(BookCopy::where('inventory_code', "INV-{$year}-0002")->exists())->toBeTrue();
    expect(BookCopy::where('inventory_code', "INV-{$year}-0003")->exists())->toBeTrue();
    expect(BookCopy::where('inventory_code', "INV-{$year}-0004")->exists())->toBeTrue();

    $copy = BookCopy::where('inventory_code', 'INV-2026-0001')->firstOrFail();

    // Show & Edit
    $this->actingAs($admin)
        ->get(route('book-copies.show', $copy))
        ->assertOk()
        ->assertSee('INV-2026-0001')
        ->assertSee('Sapiens');

    $this->actingAs($admin)
        ->get(route('book-copies.edit', $copy))
        ->assertOk();

    // Update to borrowed
    $this->actingAs($admin)
        ->put(route('book-copies.update', $copy), [
            'book_id' => $book->id,
            'inventory_code' => 'INV-2026-0001',
            'condition' => 'fair',
            'status' => 'borrowed',
        ])
        ->assertRedirect(route('book-copies.index'))
        ->assertSessionHas('success');

    // Cannot change status away from borrowed directly or delete borrowed copy
    $this->actingAs($admin)
        ->from(route('book-copies.edit', $copy))
        ->put(route('book-copies.update', $copy), [
            'book_id' => $book->id,
            'inventory_code' => 'INV-2026-0001',
            'condition' => 'fair',
            'status' => 'available',
        ])
        ->assertRedirect(route('book-copies.edit', $copy))
        ->assertSessionHas('error');

    $this->actingAs($admin)
        ->from(route('book-copies.index'))
        ->delete(route('book-copies.destroy', $copy))
        ->assertRedirect(route('book-copies.index'))
        ->assertSessionHas('error');

    // Available copy can be deleted
    $availableCopy = BookCopy::where('inventory_code', "INV-{$year}-0002")->firstOrFail();

    $this->actingAs($admin)
        ->delete(route('book-copies.destroy', $availableCopy))
        ->assertRedirect(route('book-copies.index'))
        ->assertSessionHas('success');

    expect(BookCopy::find($availableCopy->id))->toBeNull();
});

test('book and book copy seeders populate dummy data cleanly', function () {
    $this->seed([
        CategorySeeder::class,
        AuthorSeeder::class,
        PublisherSeeder::class,
        BookSeeder::class,
        BookCopySeeder::class,
    ]);

    expect(Book::count())->toBeGreaterThanOrEqual(10);
    expect(BookCopy::count())->toBeGreaterThanOrEqual(20);
    expect(BookCopy::where('status', 'available')->count())->toBeGreaterThan(0);
});
