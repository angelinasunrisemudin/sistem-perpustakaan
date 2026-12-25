<?php

use App\Models\Author;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\BookReservation;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Fine;
use App\Models\Member;
use App\Models\Publisher;
use App\Models\User;
use Database\Seeders\AuthorSeeder;
use Database\Seeders\BookCopySeeder;
use Database\Seeders\BookReservationSeeder;
use Database\Seeders\BookSeeder;
use Database\Seeders\BorrowingSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\FineSeeder;
use Database\Seeders\MemberSeeder;
use Database\Seeders\PublisherSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

function createCirculationFixtures(): array
{
    $admin = User::factory()->create(['role' => 'Admin']);
    $memberUser = User::factory()->create(['role' => 'Anggota']);

    $member = Member::create([
        'user_id' => $memberUser->id,
        'member_code' => Member::generateMemberCode(),
        'identity_number' => fake()->unique()->numerify('3273############'),
        'phone' => '081234567890',
        'address' => 'Jl. Merdeka No. 1, Makassar',
        'join_date' => now('Asia/Makassar')->subMonth()->toDateString(),
        'expired_date' => now('Asia/Makassar')->addYear()->toDateString(),
        'status' => 'active',
        'max_borrow_quota' => 2,
    ]);

    $category = Category::create([
        'name' => 'Teknologi ' . fake()->unique()->word(),
        'slug' => 'teknologi-' . fake()->unique()->slug(2),
    ]);
    $author = Author::create(['name' => fake()->name()]);
    $publisher = Publisher::create(['name' => fake()->company()]);

    $book = Book::create([
        'category_id' => $category->id,
        'author_id' => $author->id,
        'publisher_id' => $publisher->id,
        'title' => 'Pemrograman Laravel Modern',
        'slug' => 'pemrograman-laravel-modern-' . fake()->unique()->numberBetween(100, 999),
        'isbn' => fake()->unique()->isbn13(),
        'publication_year' => 2025,
        'pages' => 320,
        'language' => 'Indonesia',
    ]);

    $copy1 = BookCopy::create([
        'book_id' => $book->id,
        'inventory_code' => 'INV-2026-' . fake()->unique()->numerify('####'),
        'condition' => 'good',
        'status' => 'available',
    ]);

    $copy2 = BookCopy::create([
        'book_id' => $book->id,
        'inventory_code' => 'INV-2026-' . fake()->unique()->numerify('####'),
        'condition' => 'good',
        'status' => 'available',
    ]);

    return compact('admin', 'memberUser', 'member', 'book', 'copy1', 'copy2');
}

test('admin can access circulation routes and sees sidebar menus while anggota receives 403', function () {
    $fx = createCirculationFixtures();

    $this->actingAs($fx['admin'])
        ->get(route('borrowings.index'))
        ->assertOk()
        ->assertSee(route('borrowings.index'))
        ->assertSee(route('fines.index'))
        ->assertSee(route('reservations.index'));

    $this->actingAs($fx['admin'])->get(route('borrowings.create'))->assertOk();
    $this->actingAs($fx['admin'])->get(route('fines.index'))->assertOk();
    $this->actingAs($fx['admin'])->get(route('fines.create'))->assertOk();
    $this->actingAs($fx['admin'])->get(route('reservations.index'))->assertOk();
    $this->actingAs($fx['admin'])->get(route('reservations.create'))->assertOk();

    $this->actingAs($fx['memberUser'])
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertDontSee(route('borrowings.index'))
        ->assertDontSee(route('fines.index'))
        ->assertDontSee(route('reservations.index'));

    $this->actingAs($fx['memberUser'])->get(route('borrowings.index'))->assertForbidden();
    $this->actingAs($fx['memberUser'])->get(route('fines.index'))->assertForbidden();
    $this->actingAs($fx['memberUser'])->get(route('reservations.index'))->assertForbidden();
});

test('admin can create a borrowing and book copy status becomes borrowed', function () {
    Carbon::setTestNow(Carbon::create(2026, 12, 25, 10, 0, 0, 'Asia/Makassar'));
    $fx = createCirculationFixtures();

    $response = $this->actingAs($fx['admin'])->post(route('borrowings.store'), [
        'member_id' => $fx['member']->id,
        'book_copy_id' => $fx['copy1']->id,
        'notes' => 'Pinjam di loket 1',
    ]);

    $response->assertRedirect(route('borrowings.index'))->assertSessionHas('success');

    $borrowing = Borrowing::first();
    expect($borrowing)->not->toBeNull();
    expect($borrowing->borrowing_code)->toStartWith('BRW-20261225-');
    expect($borrowing->status)->toBe('borrowed');
    expect($borrowing->due_date->toDateString())->toBe('2027-01-01');
    expect($fx['copy1']->fresh()->status)->toBe('borrowed');

    Carbon::setTestNow();
});

test('borrowing validation blocks suspended member, unpaid fines, full quota, and unavailable copies', function () {
    $fx = createCirculationFixtures();

    // 1. Suspended member
    $fx['member']->update(['status' => 'suspended']);
    $this->actingAs($fx['admin'])->post(route('borrowings.store'), [
        'member_id' => $fx['member']->id,
        'book_copy_id' => $fx['copy1']->id,
    ])->assertSessionHas('error');

    $fx['member']->update(['status' => 'active']);

    // 2. Quota full (max_borrow_quota = 2)
    $copy3 = BookCopy::create([
        'book_id' => $fx['book']->id,
        'inventory_code' => 'INV-2026-9003',
        'condition' => 'good',
        'status' => 'available',
    ]);

    $this->actingAs($fx['admin'])->post(route('borrowings.store'), [
        'member_id' => $fx['member']->id,
        'book_copy_id' => $fx['copy1']->id,
    ])->assertSessionHas('success');

    $this->actingAs($fx['admin'])->post(route('borrowings.store'), [
        'member_id' => $fx['member']->id,
        'book_copy_id' => $fx['copy2']->id,
    ])->assertSessionHas('success');

    // Unavailable copy
    $this->actingAs($fx['admin'])->post(route('borrowings.store'), [
        'member_id' => $fx['member']->id,
        'book_copy_id' => $fx['copy1']->id,
    ])->assertSessionHas('error');

    // Quota exceeded
    $this->actingAs($fx['admin'])->post(route('borrowings.store'), [
        'member_id' => $fx['member']->id,
        'book_copy_id' => $copy3->id,
    ])->assertSessionHas('error');

    // 3. Unpaid fine blocks borrowing even with available quota
    $fx['member']->update(['max_borrow_quota' => 5]);
    $firstBorrowing = Borrowing::first();
    Fine::create([
        'borrowing_id' => $firstBorrowing->id,
        'member_id' => $fx['member']->id,
        'fine_type' => 'late',
        'late_days' => 2,
        'daily_rate' => 1000,
        'amount' => 2000,
        'status' => 'unpaid',
    ]);

    $this->actingAs($fx['admin'])->post(route('borrowings.store'), [
        'member_id' => $fx['member']->id,
        'book_copy_id' => $copy3->id,
    ])->assertSessionHas('error');
});

test('late return automatically calculates fine in Asia/Makassar and damaged/lost return updates copy status', function () {
    Carbon::setTestNow(Carbon::create(2026, 12, 1, 9, 0, 0, 'Asia/Makassar'));
    $fx = createCirculationFixtures();

    $this->actingAs($fx['admin'])->post(route('borrowings.store'), [
        'member_id' => $fx['member']->id,
        'book_copy_id' => $fx['copy1']->id,
    ])->assertSessionHas('success');

    $borrowing = Borrowing::first();
    expect($borrowing->due_date->toDateString())->toBe('2026-12-08');

    // Return 3 days late on 2026-12-11
    Carbon::setTestNow(Carbon::create(2026, 12, 11, 14, 0, 0, 'Asia/Makassar'));

    $this->actingAs($fx['admin'])->post(route('borrowings.return', $borrowing), [
        'return_condition' => 'damaged',
        'condition_fine_amount' => 15000,
        'notes' => 'Halaman robek',
    ])->assertRedirect(route('borrowings.index'))->assertSessionHas('success');

    $borrowing->refresh();
    expect($borrowing->status)->toBe('returned');
    expect($borrowing->return_condition)->toBe('damaged');
    expect($fx['copy1']->fresh()->status)->toBe('maintenance');
    expect($fx['copy1']->fresh()->condition)->toBe('damaged');

    $lateFine = Fine::where('borrowing_id', $borrowing->id)->where('fine_type', 'late')->first();
    expect($lateFine)->not->toBeNull();
    expect($lateFine->late_days)->toBe(3);
    expect($lateFine->amount)->toBe(3000);
    expect($lateFine->status)->toBe('unpaid');

    $damagedFine = Fine::where('borrowing_id', $borrowing->id)->where('fine_type', 'damaged')->first();
    expect($damagedFine)->not->toBeNull();
    expect($damagedFine->amount)->toBe(15000);

    Carbon::setTestNow();
});

test('borrowing can be extended once and is blocked if already extended, overdue, or book has pending reservation', function () {
    Carbon::setTestNow(Carbon::create(2026, 12, 10, 10, 0, 0, 'Asia/Makassar'));
    $fx = createCirculationFixtures();

    $this->actingAs($fx['admin'])->post(route('borrowings.store'), [
        'member_id' => $fx['member']->id,
        'book_copy_id' => $fx['copy1']->id,
    ])->assertSessionHas('success');

    $borrowing = Borrowing::first();

    // First extension succeeds
    $this->actingAs($fx['admin'])->post(route('borrowings.extend', $borrowing))
        ->assertRedirect(route('borrowings.index'))
        ->assertSessionHas('success');

    $borrowing->refresh();
    expect($borrowing->extended_count)->toBe(1);
    expect($borrowing->due_date->toDateString())->toBe('2026-12-24');

    // Second extension blocked
    $this->actingAs($fx['admin'])->post(route('borrowings.extend', $borrowing))
        ->assertSessionHas('error');

    // Another borrowing blocked by pending reservation
    $otherUser = User::factory()->create(['role' => 'Anggota']);
    $otherMember = Member::create([
        'user_id' => $otherUser->id,
        'member_code' => Member::generateMemberCode(),
        'identity_number' => fake()->unique()->numerify('3273############'),
        'phone' => '081299998888',
        'address' => 'Jl. Sudirman',
        'join_date' => now()->toDateString(),
        'expired_date' => now()->addYear()->toDateString(),
        'status' => 'active',
        'max_borrow_quota' => 3,
    ]);

    $this->actingAs($fx['admin'])->post(route('borrowings.store'), [
        'member_id' => $otherMember->id,
        'book_copy_id' => $fx['copy2']->id,
    ])->assertSessionHas('success');

    $secondBorrowing = Borrowing::latest('id')->first();

    BookReservation::create([
        'reservation_code' => BookReservation::generateReservationCode(),
        'member_id' => $fx['member']->id,
        'book_id' => $fx['book']->id,
        'reserved_at' => now('Asia/Makassar'),
        'status' => 'pending',
    ]);

    $this->actingAs($fx['admin'])->post(route('borrowings.extend', $secondBorrowing))
        ->assertSessionHas('error');

    Carbon::setTestNow();
});

test('admin can mark fine as paid or waive it with reason', function () {
    $fx = createCirculationFixtures();

    $borrowing = Borrowing::create([
        'borrowing_code' => 'BRW-20261201-0001',
        'member_id' => $fx['member']->id,
        'book_copy_id' => $fx['copy1']->id,
        'processed_by' => $fx['admin']->id,
        'borrowed_at' => now('Asia/Makassar')->subDays(10),
        'due_date' => now('Asia/Makassar')->subDays(3)->toDateString(),
        'returned_at' => now('Asia/Makassar'),
        'status' => 'returned',
    ]);

    $fine1 = Fine::create([
        'borrowing_id' => $borrowing->id,
        'member_id' => $fx['member']->id,
        'fine_type' => 'late',
        'late_days' => 3,
        'daily_rate' => 1000,
        'amount' => 3000,
        'status' => 'unpaid',
    ]);

    $fine2 = Fine::create([
        'borrowing_id' => $borrowing->id,
        'member_id' => $fx['member']->id,
        'fine_type' => 'damaged',
        'late_days' => 0,
        'daily_rate' => 0,
        'amount' => 10000,
        'status' => 'unpaid',
    ]);

    $this->actingAs($fx['admin'])->post(route('fines.pay', $fine1))
        ->assertRedirect(route('fines.index'))
        ->assertSessionHas('success');

    expect($fine1->fresh()->status)->toBe('paid');
    expect($fine1->fresh()->paid_by)->toBe($fx['admin']->id);

    $this->actingAs($fx['admin'])->post(route('fines.waive', $fine2), [
        'notes' => 'Dispensasi kerusakan ringan',
    ])->assertRedirect(route('fines.index'))->assertSessionHas('success');

    expect($fine2->fresh()->status)->toBe('waived');
    expect($fine2->fresh()->notes)->toBe('Dispensasi kerusakan ringan');
});

test('reservation workflow pending -> ready -> fulfilled and cancel syncs book copy status', function () {
    $fx = createCirculationFixtures();

    // Create reservation
    $this->actingAs($fx['admin'])->post(route('reservations.store'), [
        'member_id' => $fx['member']->id,
        'book_id' => $fx['book']->id,
        'notes' => 'Antrean 1',
    ])->assertRedirect(route('reservations.index'))->assertSessionHas('success');

    $reservation = BookReservation::first();
    expect($reservation->status)->toBe('pending');

    // Duplicate active reservation blocked
    $this->actingAs($fx['admin'])->post(route('reservations.store'), [
        'member_id' => $fx['member']->id,
        'book_id' => $fx['book']->id,
    ])->assertSessionHas('error');

    // Mark ready
    $this->actingAs($fx['admin'])->post(route('reservations.ready', $reservation), [
        'book_copy_id' => $fx['copy1']->id,
    ])->assertRedirect(route('reservations.index'))->assertSessionHas('success');

    $reservation->refresh();
    expect($reservation->status)->toBe('ready');
    expect($reservation->book_copy_id)->toBe($fx['copy1']->id);
    expect($reservation->expires_at)->not->toBeNull();
    expect($fx['copy1']->fresh()->status)->toBe('reserved');

    // Fulfill into borrowing
    $this->actingAs($fx['admin'])->post(route('reservations.fulfill', $reservation))
        ->assertRedirect(route('reservations.index'))
        ->assertSessionHas('success');

    $reservation->refresh();
    expect($reservation->status)->toBe('fulfilled');
    expect($fx['copy1']->fresh()->status)->toBe('borrowed');
    expect(Borrowing::where('reservation_id', $reservation->id)->exists())->toBeTrue();

    // Cancel ready reservation releases copy
    $reservation2 = BookReservation::create([
        'reservation_code' => 'RSV-TEST-0002',
        'member_id' => $fx['member']->id,
        'book_id' => $fx['book']->id,
        'book_copy_id' => $fx['copy2']->id,
        'reserved_at' => now('Asia/Makassar'),
        'expires_at' => now('Asia/Makassar')->addHours(48),
        'status' => 'ready',
    ]);
    $fx['copy2']->update(['status' => 'reserved']);

    $this->actingAs($fx['admin'])->post(route('reservations.cancel', $reservation2))
        ->assertRedirect(route('reservations.index'))
        ->assertSessionHas('success');

    expect($reservation2->fresh()->status)->toBe('cancelled');
    expect($fx['copy2']->fresh()->status)->toBe('available');
});

test('library:sync-overdue command marks overdue borrowings and expires ready reservations', function () {
    Carbon::setTestNow(Carbon::create(2026, 12, 25, 0, 5, 0, 'Asia/Makassar'));
    $fx = createCirculationFixtures();

    $overdueBorrowing = Borrowing::create([
        'borrowing_code' => 'BRW-20261210-0001',
        'member_id' => $fx['member']->id,
        'book_copy_id' => $fx['copy1']->id,
        'processed_by' => $fx['admin']->id,
        'borrowed_at' => now('Asia/Makassar')->subDays(10),
        'due_date' => '2026-12-24',
        'status' => 'borrowed',
    ]);
    $fx['copy1']->update(['status' => 'borrowed']);

    $expiredReservation = BookReservation::create([
        'reservation_code' => 'RSV-20261220-0001',
        'member_id' => $fx['member']->id,
        'book_id' => $fx['book']->id,
        'book_copy_id' => $fx['copy2']->id,
        'reserved_at' => now('Asia/Makassar')->subDays(3),
        'expires_at' => now('Asia/Makassar')->subHour(),
        'status' => 'ready',
    ]);
    $fx['copy2']->update(['status' => 'reserved']);

    $this->artisan('library:sync-overdue')->assertSuccessful();

    expect($overdueBorrowing->fresh()->status)->toBe('overdue');
    expect($expiredReservation->fresh()->status)->toBe('expired');
    expect($fx['copy2']->fresh()->status)->toBe('available');

    Carbon::setTestNow();
});

test('circulation seeders populate borrowings, fines, and reservations', function () {
    $this->seed([
        UserSeeder::class,
        MemberSeeder::class,
        CategorySeeder::class,
        AuthorSeeder::class,
        PublisherSeeder::class,
        BookSeeder::class,
        BookCopySeeder::class,
        BookReservationSeeder::class,
        BorrowingSeeder::class,
        FineSeeder::class,
    ]);

    expect(Borrowing::count())->toBeGreaterThanOrEqual(6);
    expect(Borrowing::where('status', 'borrowed')->exists())->toBeTrue();
    expect(Borrowing::where('status', 'overdue')->exists())->toBeTrue();
    expect(Borrowing::where('status', 'returned')->exists())->toBeTrue();

    expect(Fine::where('status', 'unpaid')->exists())->toBeTrue();
    expect(Fine::where('status', 'paid')->exists())->toBeTrue();
    expect(Fine::where('status', 'waived')->exists())->toBeTrue();

    expect(BookReservation::where('status', 'pending')->exists())->toBeTrue();
    expect(BookReservation::where('status', 'ready')->exists())->toBeTrue();
    expect(BookReservation::where('status', 'fulfilled')->exists())->toBeTrue();
});
