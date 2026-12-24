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
                'app_name' => 'NiceDash',
                'copyright' => '© 2026 NiceDash. All rights reserved.',
                'keywords' => 'NiceDash, dashboard, analytics, admin panel, statistik, laporan bisnis, bootstrap 5',
                'description' => 'NiceDash Analytics Dashboard untuk memantau statistik kunjungan, pendapatan, konversi, dan performa bisnis secara real-time.',
                'logo' => null,
            ]
        );
    }
}
