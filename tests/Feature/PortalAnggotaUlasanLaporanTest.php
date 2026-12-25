<?php

use App\Models\Author;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\BookReservation;
use App\Models\BookReview;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Fine;
use App\Models\Member;
use App\Models\Publisher;
use App\Models\User;
use Database\Seeders\BookReviewSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createPortalFixtures(): array
{
    $admin = User::factory()->create(['role' => 'Admin']);
    $memberUser1 = User::factory()->create(['role' => 'Anggota', 'name' => 'Budi Santoso']);
    $memberUser2 = User::factory()->create(['role' => 'Anggota', 'name' => 'Siti Aminah']);

    $member1 = Member::create([
        'user_id' => $memberUser1->id,
        'member_code' => 'ANG-2026-001',
        'identity_number' => '3273000000000001',
        'phone' => '081234567891',
        'address' => 'Jl. Ahmad Yani No. 1, Makassar',
        'join_date' => now('Asia/Makassar')->subMonth()->toDateString(),
        'expired_date' => now('Asia/Makassar')->addYear()->toDateString(),
        'status' => 'active',
        'max_borrow_quota' => 3,
    ]);

    $member2 = Member::create([
        'user_id' => $memberUser2->id,
        'member_code' => 'ANG-2026-002',
        'identity_number' => '3273000000000002',
        'phone' => '081234567892',
        'address' => 'Jl. Sudirman No. 2, Makassar',
        'join_date' => now('Asia/Makassar')->subMonth()->toDateString(),
        'expired_date' => now('Asia/Makassar')->addYear()->toDateString(),
        'status' => 'active',
        'max_borrow_quota' => 3,
    ]);

    $category = Category::create(['name' => 'Teknologi Informasi', 'slug' => 'teknologi-informasi']);
    $author = Author::create(['name' => 'Rinaldi Munir']);
    $publisher = Publisher::create(['name' => 'Informatika']);

    $book1 = Book::create([
        'category_id' => $category->id,
        'author_id' => $author->id,
        'publisher_id' => $publisher->id,
        'title' => 'Algoritma dan Pemrograman',
        'slug' => 'algoritma-dan-pemrograman',
        'isbn' => '9786026232101',
        'publication_year' => 2024,
        'pages' => 420,
        'language' => 'Indonesia',
        'shelf_location' => 'RAK-A1',
        'synopsis' => 'Buku pengantar algoritma dan struktur data.',
    ]);

    $book2 = Book::create([
        'category_id' => $category->id,
        'author_id' => $author->id,
        'publisher_id' => $publisher->id,
        'title' => 'Basis Data Relasional',
        'slug' => 'basis-data-relasional',
        'isbn' => '9786026232102',
        'publication_year' => 2025,
        'pages' => 350,
        'language' => 'Indonesia',
        'shelf_location' => 'RAK-A2',
    ]);

    $copy1 = BookCopy::create([
        'book_id' => $book1->id,
        'inventory_code' => 'INV-001',
        'condition' => 'good',
        'status' => 'borrowed',
    ]);

    $copy2 = BookCopy::create([
        'book_id' => $book2->id,
        'inventory_code' => 'INV-002',
        'condition' => 'good',
        'status' => 'available',
    ]);

    $borrowing1 = Borrowing::create([
        'borrowing_code' => 'BRW-20261201-0001',
        'member_id' => $member1->id,
        'book_copy_id' => $copy1->id,
        'processed_by' => $admin->id,
        'borrowed_at' => now('Asia/Makassar')->subDays(5),
        'due_date' => now('Asia/Makassar')->addDays(2)->toDateString(),
        'status' => 'borrowed',
    ]);

    return compact('admin', 'memberUser1', 'memberUser2', 'member1', 'member2', 'book1', 'book2', 'copy1', 'copy2', 'borrowing1');
}

it('memungkinkan anggota dan admin menelusuri katalog dan melihat detail buku', function () {
    $fx = createPortalFixtures();

    $this->actingAs($fx['memberUser1'])
        ->get(route('catalog.index', ['q' => 'Algoritma']))
        ->assertOk()
        ->assertSee('Algoritma dan Pemrograman')
        ->assertDontSee('Basis Data Relasional');

    $this->actingAs($fx['memberUser1'])
        ->get(route('catalog.show', $fx['book1']->slug))
        ->assertOk()
        ->assertSee('Algoritma dan Pemrograman')
        ->assertSee('RAK-A1')
        ->assertSee('INV-001');
});

it('mengizinkan anggota mengulas buku yang pernah dipinjam dan menolak yang belum pernah meminjam', function () {
    $fx = createPortalFixtures();

    // Member 2 belum pernah meminjam book1 -> 403
    $this->actingAs($fx['memberUser2'])
        ->post(route('catalog.review', $fx['book1']->slug), [
            'rating' => 5,
            'review' => 'Bagus sekali',
        ])
        ->assertForbidden();

    // Member 1 pernah meminjam book1 -> bisa membuat ulasan
    $this->actingAs($fx['memberUser1'])
        ->post(route('catalog.review', $fx['book1']->slug), [
            'rating' => 4,
            'review' => 'Sangat membantu.',
        ])
        ->assertRedirect(route('catalog.show', $fx['book1']->slug));

    $this->assertDatabaseHas('book_reviews', [
        'book_id' => $fx['book1']->id,
        'member_id' => $fx['member1']->id,
        'rating' => 4,
        'review' => 'Sangat membantu.',
        'is_visible' => true,
    ]);

    // Member 1 memperbarui ulasan yang sama (tetap 1 record)
    $this->actingAs($fx['memberUser1'])
        ->post(route('catalog.review', $fx['book1']->slug), [
            'rating' => 5,
            'review' => 'Revisi: luar biasa lengkap.',
        ])
        ->assertRedirect(route('catalog.show', $fx['book1']->slug));

    expect(BookReview::where('book_id', $fx['book1']->id)->where('member_id', $fx['member1']->id)->count())->toBe(1);
    $this->assertDatabaseHas('book_reviews', [
        'book_id' => $fx['book1']->id,
        'member_id' => $fx['member1']->id,
        'rating' => 5,
        'review' => 'Revisi: luar biasa lengkap.',
    ]);
});

it('mengizinkan admin memoderasi ulasan dan melarang anggota mengakses moderasi', function () {
    $fx = createPortalFixtures();

    $review = BookReview::create([
        'book_id' => $fx['book1']->id,
        'member_id' => $fx['member1']->id,
        'rating' => 5,
        'review' => 'Ulasan awal',
        'is_visible' => true,
    ]);

    $this->actingAs($fx['memberUser1'])
        ->get(route('reviews.index'))
        ->assertForbidden();

    $this->actingAs($fx['admin'])
        ->get(route('reviews.index'))
        ->assertOk()
        ->assertSee('Ulasan awal');

    // Admin menyembunyikan ulasan
    $this->actingAs($fx['admin'])
        ->put(route('reviews.update', $review->id), ['is_visible' => 0])
        ->assertRedirect(route('reviews.index'));

    expect($review->fresh()->is_visible)->toBeFalse();

    // Ulasan tersembunyi tidak tampil di halaman katalog
    $this->actingAs($fx['memberUser2'])
        ->get(route('catalog.show', $fx['book1']->slug))
        ->assertOk()
        ->assertDontSee('Ulasan awal');

    // Admin menghapus ulasan
    $this->actingAs($fx['admin'])
        ->delete(route('reviews.destroy', $review->id))
        ->assertRedirect(route('reviews.index'));

    $this->assertDatabaseMissing('book_reviews', ['id' => $review->id]);
});

it('menyediakan portal mandiri anggota dengan proteksi kepemilikan data', function () {
    $fx = createPortalFixtures();

    Fine::create([
        'borrowing_id' => $fx['borrowing1']->id,
        'member_id' => $fx['member1']->id,
        'fine_type' => 'late',
        'late_days' => 2,
        'daily_rate' => 1000,
        'amount' => 2000,
        'status' => 'unpaid',
    ]);

    $this->actingAs($fx['memberUser1'])
        ->get(route('member.borrowings.index'))
        ->assertOk()
        ->assertSee('BRW-20261201-0001')
        ->assertSee('Algoritma dan Pemrograman');

    $this->actingAs($fx['memberUser1'])
        ->get(route('member.fines.index'))
        ->assertOk()
        ->assertSee('Rp 2.000');

    // Member 2 mengajukan reservasi
    $this->actingAs($fx['memberUser2'])
        ->post(route('member.reservations.store'), [
            'book_id' => $fx['book2']->id,
            'notes' => 'Butuh untuk referensi',
        ])
        ->assertRedirect(route('member.reservations.index'));

    $reservation = BookReservation::where('member_id', $fx['member2']->id)->firstOrFail();

    // Member 1 mencoba membatalkan reservasi milik Member 2 -> 403
    $this->actingAs($fx['memberUser1'])
        ->patch(route('member.reservations.cancel', $reservation->id))
        ->assertForbidden();

    // Member 2 membatalkan reservasinya sendiri -> berhasil
    $this->actingAs($fx['memberUser2'])
        ->patch(route('member.reservations.cancel', $reservation->id))
        ->assertRedirect(route('member.reservations.index'));

    expect($reservation->fresh()->status)->toBe('cancelled');

    // Admin dilarang mengakses portal khusus Anggota
    $this->actingAs($fx['admin'])
        ->get(route('member.borrowings.index'))
        ->assertForbidden();
});

it('mengizinkan admin mengakses 4 laporan perpustakaan dan menolak anggota', function () {
    $fx = createPortalFixtures();

    foreach (['reports.index', 'reports.inventory', 'reports.circulations', 'reports.fines', 'reports.popular'] as $routeName) {
        $this->actingAs($fx['memberUser1'])
            ->get(route($routeName))
            ->assertForbidden();

        $this->actingAs($fx['admin'])
            ->get(route($routeName))
            ->assertOk();
    }

    // Uji ekspor CSV
    $this->actingAs($fx['admin'])
        ->get(route('reports.inventory', ['export' => 'csv']))
        ->assertOk()
        ->assertHeader('content-type', 'text/csv; charset=UTF-8');
});

it('menampilkan dashboard sesuai role admin dan anggota serta menjalankan BookReviewSeeder', function () {
    $fx = createPortalFixtures();

    $this->seed(BookReviewSeeder::class);

    $this->assertDatabaseHas('book_reviews', [
        'book_id' => $fx['book1']->id,
        'member_id' => $fx['member1']->id,
    ]);

    $this->actingAs($fx['admin'])
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertSee('Tren Peminjaman Bulanan')
        ->assertSee('Distribusi Pengguna');

    $this->actingAs($fx['memberUser1'])
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertSee('Rekomendasi Buku Populer')
        ->assertSee('Sedang Dipinjam');
});
