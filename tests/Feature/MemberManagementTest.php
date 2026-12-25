<?php

use App\Models\Member;
use App\Models\User;
use Database\Seeders\MemberSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function createMemberRecord(array $userOverrides = [], array $memberOverrides = []): Member
{
    $user = User::factory()->create(array_merge([
        'role' => 'Anggota',
    ], $userOverrides));

    return Member::create(array_merge([
        'user_id' => $user->id,
        'member_code' => Member::generateMemberCode(),
        'identity_number' => fake()->unique()->numerify('3273############'),
        'phone' => '081234567890',
        'address' => 'Jl. Merdeka No. 1, Bandung',
        'join_date' => now()->subMonth()->toDateString(),
        'expired_date' => now()->addYear()->toDateString(),
        'status' => 'active',
        'max_borrow_quota' => 3,
    ], $memberOverrides));
}

test('admin can access members routes and sees members menu in sidebar', function () {
    $admin = User::factory()->create(['role' => 'Admin']);
    $member = createMemberRecord();

    $this->actingAs($admin)
        ->get(route('members.index'))
        ->assertOk()
        ->assertSee(route('members.index'))
        ->assertSee($member->member_code)
        ->assertSee($member->user->name);

    $this->actingAs($admin)->get(route('members.create'))->assertOk();
    $this->actingAs($admin)->get(route('members.show', $member))->assertOk();
    $this->actingAs($admin)->get(route('members.edit', $member))->assertOk();
});

test('anggota receives 403 on all members routes and does not see members menu', function () {
    $anggota = User::factory()->create(['role' => 'Anggota']);
    $member = createMemberRecord();

    $this->actingAs($anggota)
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertDontSee(route('members.index'));

    $this->actingAs($anggota)->get(route('members.index'))->assertForbidden();
    $this->actingAs($anggota)->get(route('members.create'))->assertForbidden();
    $this->actingAs($anggota)->get(route('members.show', $member))->assertForbidden();
    $this->actingAs($anggota)->get(route('members.edit', $member))->assertForbidden();
    $this->actingAs($anggota)->post(route('members.store'), [])->assertForbidden();
    $this->actingAs($anggota)->put(route('members.update', $member), [])->assertForbidden();
    $this->actingAs($anggota)->delete(route('members.destroy', $member))->assertForbidden();
});

test('admin can store a new member with synced user and auto-generated member code', function () {
    Storage::fake('public');
    $admin = User::factory()->create(['role' => 'Admin']);

    $response = $this->actingAs($admin)->post(route('members.store'), [
        'name' => 'Sari Indah',
        'email' => 'sari.indah@perpustakaan.id',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
        'avatar' => UploadedFile::fake()->image('avatar.jpg'),
        'identity_number' => '3273019901010099',
        'phone' => '081299887766',
        'address' => 'Jl. Asia Afrika No. 10, Bandung',
        'join_date' => now()->toDateString(),
        'expired_date' => now()->addYear()->toDateString(),
        'status' => 'active',
        'max_borrow_quota' => 3,
    ]);

    $response->assertRedirect(route('members.index'))
        ->assertSessionHas('success');

    $user = User::where('email', 'sari.indah@perpustakaan.id')->first();
    expect($user)->not->toBeNull();
    expect($user->role)->toBe('Anggota');
    expect($user->avatar)->not->toBeNull();
    Storage::disk('public')->assertExists($user->avatar);

    $member = $user->member;
    expect($member)->not->toBeNull();
    expect($member->member_code)->toMatch('/^ANG-\d{4}-\d{3}$/');
    expect($member->identity_number)->toBe('3273019901010099');
    expect($member->max_borrow_quota)->toBe(3);
});

test('admin can update member and user data atomically', function () {
    $admin = User::factory()->create(['role' => 'Admin']);
    $member = createMemberRecord([
        'name' => 'Nama Lama',
        'email' => 'lama@perpustakaan.id',
    ], [
        'identity_number' => '3273010101010011',
        'status' => 'active',
        'max_borrow_quota' => 3,
    ]);

    $response = $this->actingAs($admin)->put(route('members.update', $member), [
        'name' => 'Nama Baru',
        'email' => 'lama@perpustakaan.id',
        'password' => '',
        'password_confirmation' => '',
        'identity_number' => '3273010101010011',
        'phone' => '081300001111',
        'address' => 'Jl. Braga No. 5, Bandung',
        'join_date' => $member->join_date->toDateString(),
        'expired_date' => $member->expired_date->toDateString(),
        'status' => 'suspended',
        'max_borrow_quota' => 5,
    ]);

    $response->assertRedirect(route('members.index'))
        ->assertSessionHas('success');

    $member->refresh()->load('user');
    expect($member->user->name)->toBe('Nama Baru');
    expect($member->status)->toBe('suspended');
    expect($member->max_borrow_quota)->toBe(5);
    expect($member->phone)->toBe('081300001111');
});

test('admin can delete member and cascade delete user', function () {
    Storage::fake('public');
    $admin = User::factory()->create(['role' => 'Admin']);
    $avatarPath = UploadedFile::fake()->image('avatar.png')->store('avatars', 'public');
    $member = createMemberRecord(['avatar' => $avatarPath]);
    $userId = $member->user_id;

    $response = $this->actingAs($admin)->delete(route('members.destroy', $member));

    $response->assertRedirect(route('members.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('members', ['id' => $member->id]);
    $this->assertDatabaseMissing('users', ['id' => $userId]);
    Storage::disk('public')->assertMissing($avatarPath);
});

test('member isActive helper and active scope respect status and expired_date', function () {
    $activeMember = createMemberRecord([], [
        'status' => 'active',
        'expired_date' => now()->addDays(10)->toDateString(),
    ]);
    $expiredMember = createMemberRecord([], [
        'status' => 'active',
        'expired_date' => now()->subDay()->toDateString(),
    ]);
    $suspendedMember = createMemberRecord([], [
        'status' => 'suspended',
        'expired_date' => now()->addDays(10)->toDateString(),
    ]);

    expect($activeMember->isActive())->toBeTrue();
    expect($expiredMember->isActive())->toBeFalse();
    expect($suspendedMember->isActive())->toBeFalse();

    $activeIds = Member::active()->pluck('id')->all();
    expect($activeIds)->toContain($activeMember->id);
    expect($activeIds)->not->toContain($expiredMember->id);
    expect($activeIds)->not->toContain($suspendedMember->id);
});

test('user and member seeders populate member profiles for all anggota users', function () {
    $this->seed([
        UserSeeder::class,
        MemberSeeder::class,
    ]);

    $anggotaUsers = User::where('role', 'Anggota')->get();
    expect($anggotaUsers)->not->toBeEmpty();

    foreach ($anggotaUsers as $user) {
        expect($user->member)->not->toBeNull();
        expect($user->member->member_code)->toMatch('/^ANG-\d{4}-\d{3}$/');
    }

    expect(Member::where('status', 'active')->count())->toBeGreaterThanOrEqual(4);
    expect(Member::where('status', 'suspended')->count())->toBe(1);
    expect(Member::where('status', 'inactive')->count())->toBe(1);
});
