<?php

use App\Models\Author;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\User;
use Database\Seeders\AuthorSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\PublisherSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin can access master data katalog routes and sees sidebar menus', function () {
    $admin = User::factory()->create(['role' => 'Admin']);

    $this->actingAs($admin)
        ->get(route('categories.index'))
        ->assertOk()
        ->assertSee(route('categories.index'))
        ->assertSee(route('authors.index'))
        ->assertSee(route('publishers.index'));

    $this->actingAs($admin)
        ->get(route('authors.index'))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('publishers.index'))
        ->assertOk();
});

test('anggota receives 403 on all master data katalog routes and does not see sidebar menus', function () {
    $anggota = User::factory()->create(['role' => 'Anggota']);
    $category = Category::create(['name' => 'Fiksi', 'slug' => 'fiksi']);
    $author = Author::create(['name' => 'Andrea Hirata']);
    $publisher = Publisher::create(['name' => 'Bentang Pustaka']);

    $this->actingAs($anggota)
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertDontSee(route('categories.index'))
        ->assertDontSee(route('authors.index'))
        ->assertDontSee(route('publishers.index'));

    $forbiddenGets = [
        route('categories.index'),
        route('categories.create'),
        route('categories.show', $category),
        route('categories.edit', $category),
        route('authors.index'),
        route('authors.create'),
        route('authors.show', $author),
        route('authors.edit', $author),
        route('publishers.index'),
        route('publishers.create'),
        route('publishers.show', $publisher),
        route('publishers.edit', $publisher),
    ];

    foreach ($forbiddenGets as $url) {
        $this->actingAs($anggota)->get($url)->assertForbidden();
    }

    $this->actingAs($anggota)->post(route('categories.store'), [])->assertForbidden();
    $this->actingAs($anggota)->put(route('categories.update', $category), [])->assertForbidden();
    $this->actingAs($anggota)->delete(route('categories.destroy', $category))->assertForbidden();

    $this->actingAs($anggota)->post(route('authors.store'), [])->assertForbidden();
    $this->actingAs($anggota)->put(route('authors.update', $author), [])->assertForbidden();
    $this->actingAs($anggota)->delete(route('authors.destroy', $author))->assertForbidden();

    $this->actingAs($anggota)->post(route('publishers.store'), [])->assertForbidden();
    $this->actingAs($anggota)->put(route('publishers.update', $publisher), [])->assertForbidden();
    $this->actingAs($anggota)->delete(route('publishers.destroy', $publisher))->assertForbidden();
});

test('admin can perform full crud and validation on categories', function () {
    $admin = User::factory()->create(['role' => 'Admin']);

    // Validation error when name is empty
    $this->actingAs($admin)
        ->from(route('categories.create'))
        ->post(route('categories.store'), ['name' => ''])
        ->assertRedirect(route('categories.create'))
        ->assertSessionHasErrors('name');

    // Create
    $this->actingAs($admin)
        ->post(route('categories.store'), [
            'name' => 'Teknologi Informasi',
            'description' => 'Buku pemrograman dan komputer.',
        ])
        ->assertRedirect(route('categories.index'))
        ->assertSessionHas('success');

    $category = Category::where('slug', 'teknologi-informasi')->firstOrFail();
    expect($category->name)->toBe('Teknologi Informasi');

    // Duplicate name validation
    $this->actingAs($admin)
        ->from(route('categories.create'))
        ->post(route('categories.store'), ['name' => 'Teknologi Informasi'])
        ->assertSessionHasErrors('name');

    // Show partial HTML
    $this->actingAs($admin)
        ->get(route('categories.show', $category))
        ->assertOk()
        ->assertSee('Teknologi Informasi')
        ->assertSee('teknologi-informasi');

    // Edit & Update
    $this->actingAs($admin)
        ->get(route('categories.edit', $category))
        ->assertOk();

    $this->actingAs($admin)
        ->put(route('categories.update', $category), [
            'name' => 'Teknologi & Komputer',
            'description' => 'Deskripsi diperbarui.',
        ])
        ->assertRedirect(route('categories.index'))
        ->assertSessionHas('success');

    $category->refresh();
    expect($category->name)->toBe('Teknologi & Komputer')
        ->and($category->slug)->toBe('teknologi-komputer');

    // Delete
    $this->actingAs($admin)
        ->delete(route('categories.destroy', $category))
        ->assertRedirect(route('categories.index'))
        ->assertSessionHas('success');

    expect(Category::find($category->id))->toBeNull();
});

test('admin can perform full crud and validation on authors', function () {
    $admin = User::factory()->create(['role' => 'Admin']);

    // Validation error
    $this->actingAs($admin)
        ->from(route('authors.create'))
        ->post(route('authors.store'), [
            'name' => '',
            'birth_year' => 999,
        ])
        ->assertSessionHasErrors(['name', 'birth_year']);

    // Create
    $this->actingAs($admin)
        ->post(route('authors.store'), [
            'name' => 'Andrea Hirata',
            'nationality' => 'Indonesia',
            'birth_year' => 1967,
            'bio' => 'Penulis Laskar Pelangi.',
        ])
        ->assertRedirect(route('authors.index'))
        ->assertSessionHas('success');

    $author = Author::where('name', 'Andrea Hirata')->firstOrFail();
    expect($author->birth_year)->toBeInt()->toBe(1967);

    // Show & Edit
    $this->actingAs($admin)
        ->get(route('authors.show', $author))
        ->assertOk()
        ->assertSee('Andrea Hirata');

    $this->actingAs($admin)
        ->get(route('authors.edit', $author))
        ->assertOk();

    // Update
    $this->actingAs($admin)
        ->put(route('authors.update', $author), [
            'name' => 'Andrea Hirata Seman',
            'nationality' => 'Indonesia',
            'birth_year' => 1967,
            'bio' => 'Biografi diperbarui.',
        ])
        ->assertRedirect(route('authors.index'))
        ->assertSessionHas('success');

    expect($author->fresh()->name)->toBe('Andrea Hirata Seman');

    // Delete
    $this->actingAs($admin)
        ->delete(route('authors.destroy', $author))
        ->assertRedirect(route('authors.index'))
        ->assertSessionHas('success');

    expect(Author::find($author->id))->toBeNull();
});

test('admin can perform full crud and validation on publishers', function () {
    $admin = User::factory()->create(['role' => 'Admin']);

    // Validation error
    $this->actingAs($admin)
        ->from(route('publishers.create'))
        ->post(route('publishers.store'), [
            'name' => '',
            'email' => 'bukan-email',
            'website' => 'bukan-url',
        ])
        ->assertSessionHasErrors(['name', 'email', 'website']);

    // Create
    $this->actingAs($admin)
        ->post(route('publishers.store'), [
            'name' => 'Gramedia Pustaka Utama',
            'phone' => '(021) 53650110',
            'email' => 'redaksi@gramedia.com',
            'website' => 'https://www.gramedia.com',
            'address' => 'Jl. Palmerah Barat 29-37, Jakarta',
        ])
        ->assertRedirect(route('publishers.index'))
        ->assertSessionHas('success');

    $publisher = Publisher::where('name', 'Gramedia Pustaka Utama')->firstOrFail();

    // Duplicate name validation
    $this->actingAs($admin)
        ->from(route('publishers.create'))
        ->post(route('publishers.store'), ['name' => 'Gramedia Pustaka Utama'])
        ->assertSessionHasErrors('name');

    // Show & Edit
    $this->actingAs($admin)
        ->get(route('publishers.show', $publisher))
        ->assertOk()
        ->assertSee('Gramedia Pustaka Utama');

    $this->actingAs($admin)
        ->get(route('publishers.edit', $publisher))
        ->assertOk();

    // Update
    $this->actingAs($admin)
        ->put(route('publishers.update', $publisher), [
            'name' => 'PT Gramedia Pustaka Utama',
            'phone' => '(021) 53650110',
            'email' => 'redaksi@gramedia.com',
            'website' => 'https://www.gramedia.com',
            'address' => 'Jakarta Pusat',
        ])
        ->assertRedirect(route('publishers.index'))
        ->assertSessionHas('success');

    expect($publisher->fresh()->name)->toBe('PT Gramedia Pustaka Utama');

    // Delete
    $this->actingAs($admin)
        ->delete(route('publishers.destroy', $publisher))
        ->assertRedirect(route('publishers.index'))
        ->assertSessionHas('success');

    expect(Publisher::find($publisher->id))->toBeNull();
});

test('master data katalog seeders populate categories, authors, and publishers', function () {
    $this->seed([
        CategorySeeder::class,
        AuthorSeeder::class,
        PublisherSeeder::class,
    ]);

    expect(Category::count())->toBeGreaterThanOrEqual(5)
        ->and(Author::count())->toBeGreaterThanOrEqual(5)
        ->and(Publisher::count())->toBeGreaterThanOrEqual(5)
        ->and(Category::where('slug', 'teknologi-informasi')->exists())->toBeTrue();
});
