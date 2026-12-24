<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::updateOrCreate(
            ['id' => 1],
            [
                'app_name' => 'Sistem Perpustakaan',
                'copyright' => '© 2026 Sistem Informasi Perpustakaan. All rights reserved.',
                'keywords' => 'perpustakaan, sistem informasi perpustakaan, katalog buku, peminjaman, anggota, literasi',
                'description' => 'Sistem Informasi Perpustakaan untuk mengelola katalog buku, data anggota, sirkulasi peminjaman, pengembalian, dan laporan perpustakaan.',
                'logo' => null,
            ]
        );
    }
}
