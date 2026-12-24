<?php

use App\Models\Setting;
use App\Models\User;
use Database\Seeders\SettingSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest can view login page and authenticate with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'admin@perpustakaan.test',
        'password' => 'password123',
        'role' => 'Admin',
    ]);

    $this->get(route('login'))
        ->assertOk();

    $this->post(route('login.authenticate'), [
        'email' => 'admin@perpustakaan.test',
        'password' => 'password123',
    ])->assertRedirect(route('dashboard.index'));

    $this->assertAuthenticatedAs($user);
});

test('user cannot authenticate with invalid credentials', function () {
    User::factory()->create([
        'email' => 'anggota@perpustakaan.test',
        'password' => 'password123',
        'role' => 'Anggota',
    ]);

    $this->from(route('login'))
        ->post(route('login.authenticate'), [
            'email' => 'anggota@perpustakaan.test',
            'password' => 'wrong-password',
        ])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('authenticated user can switch user via quick switch', function () {
    $admin = User::factory()->create(['role' => 'Admin']);
    $anggota = User::factory()->create(['role' => 'Anggota']);

    $this->actingAs($admin)
        ->post(route('switch-user'), ['user_id' => $anggota->id])
        ->assertRedirect(route('dashboard.index'));

    $this->assertAuthenticatedAs($anggota);
});

test('admin can access user management and setting routes and sees sidebar menus', function () {
    $admin = User::factory()->create(['role' => 'Admin']);

    $this->actingAs($admin)
        ->get(route('user.index'))
        ->assertOk()
        ->assertSee(route('user.index'))
        ->assertSee(route('setting.index'));

    $this->actingAs($admin)
        ->get(route('setting.index'))
        ->assertOk();
});

test('anggota receives 403 on user management and setting routes and does not see admin menus', function () {
    $anggota = User::factory()->create(['role' => 'Anggota']);

    $this->actingAs($anggota)
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertDontSee(route('user.index'))
        ->assertDontSee(route('setting.index'));

    $this->actingAs($anggota)
        ->get(route('dashboard.show'))
        ->assertOk();

    $this->actingAs($anggota)
        ->get(route('user.index'))
        ->assertForbidden();

    $this->actingAs($anggota)
        ->get(route('user.create'))
        ->assertForbidden();

    $this->actingAs($anggota)
        ->post(route('user.store'), [])
        ->assertForbidden();

    $this->actingAs($anggota)
        ->get(route('setting.index'))
        ->assertForbidden();

    $this->actingAs($anggota)
        ->put(route('setting.update'), [])
        ->assertForbidden();
});

test('admin can perform full crud on users with admin and anggota roles', function () {
    $admin = User::factory()->create(['role' => 'Admin']);

    // Create Anggota
    $this->actingAs($admin)
        ->post(route('user.store'), [
            'name' => 'Siswa Baru',
            'email' => 'siswa.baru@perpustakaan.test',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'Anggota',
        ])
        ->assertRedirect(route('user.index'))
        ->assertSessionHas('success');

    $createdUser = User::where('email', 'siswa.baru@perpustakaan.test')->first();
    expect($createdUser)->not->toBeNull();
    expect($createdUser->role)->toBe('Anggota');

    // Reject Superadmin role
    $this->actingAs($admin)
        ->post(route('user.store'), [
            'name' => 'Invalid Role',
            'email' => 'invalid@perpustakaan.test',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'Superadmin',
        ])
        ->assertSessionHasErrors('role');

    // Show detail
    $this->actingAs($admin)
        ->get(route('user.show', $createdUser))
        ->assertOk()
        ->assertSee('Siswa Baru')
        ->assertSee('Anggota');

    // Update user to Admin
    $this->actingAs($admin)
        ->put(route('user.update', $createdUser), [
            'name' => 'Siswa Diubah',
            'email' => 'siswa.baru@perpustakaan.test',
            'role' => 'Admin',
        ])
        ->assertRedirect(route('user.index'))
        ->assertSessionHas('success');

    expect($createdUser->fresh()->name)->toBe('Siswa Diubah');
    expect($createdUser->fresh()->role)->toBe('Admin');

    // Delete user
    $this->actingAs($admin)
        ->delete(route('user.destroy', $createdUser))
        ->assertRedirect(route('user.index'))
        ->assertSessionHas('success');

    expect(User::find($createdUser->id))->toBeNull();
});

test('dashboard displays accurate user role statistics and chart labels', function () {
    $admin = User::factory()->create(['role' => 'Admin']);
    User::factory()->count(4)->create(['role' => 'Anggota']);

    $this->actingAs($admin)
        ->get(route('dashboard.index'))
        ->assertOk()
        ->assertViewHas('totalUsers', 5)
        ->assertViewHas('adminCount', 1)
        ->assertViewHas('anggotaCount', 4)
        ->assertSee('labels: ["Admin", "Anggota"]', false)
        ->assertSee('data: [1, 4]', false);
});

test('seeders populate admin and anggota users and library settings', function () {
    $this->seed([UserSeeder::class, SettingSeeder::class]);

    expect(User::where('role', 'Admin')->count())->toBeGreaterThanOrEqual(1);
    expect(User::where('role', 'Anggota')->count())->toBeGreaterThanOrEqual(5);
    expect(User::where('role', 'Superadmin')->count())->toBe(0);
    expect(Setting::first()?->app_name)->toBe('Sistem Perpustakaan');
});
