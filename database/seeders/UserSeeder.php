<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@gmail.com',
            'role' => 'Admin',
        ]);

        User::factory()->create([
            'name' => 'Siti Nurhaliza',
            'email' => 'pustakawan@perpustakaan.id',
            'role' => 'Admin',
        ]);

        $anggotaList = [
            ['name' => 'Budi Santoso', 'email' => 'budi.santoso@perpustakaan.id'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi.lestari@perpustakaan.id'],
            ['name' => 'Rizky Pratama', 'email' => 'rizky.pratama@perpustakaan.id'],
            ['name' => 'Putri Ayu', 'email' => 'putri.ayu@perpustakaan.id'],
            ['name' => 'Ahmad Fauzi', 'email' => 'ahmad.fauzi@perpustakaan.id'],
            ['name' => 'Nadia Permata', 'email' => 'nadia.permata@perpustakaan.id'],
        ];

        foreach ($anggotaList as $anggota) {
            User::factory()->create([
                'name' => $anggota['name'],
                'email' => $anggota['email'],
                'role' => 'Anggota',
            ]);
        }
    }
}
