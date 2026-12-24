<?php

namespace Database\Seeders;

use App\Models\Publisher;
use Illuminate\Database\Seeder;

class PublisherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $publishers = [
            [
                'name' => 'Gramedia Pustaka Utama',
                'address' => 'Jl. Palmerah Barat 29-37, Jakarta Pusat 10270',
                'phone' => '(021) 53650110',
                'email' => 'redaksi@gramediapustakautama.id',
                'website' => 'https://www.gramedia.com',
            ],
            [
                'name' => 'Mizan Pustaka',
                'address' => 'Jl. Cinambo No. 135, Cisaranten Wetan, Bandung 40294',
                'phone' => '(022) 7834310',
                'email' => 'info@mizan.com',
                'website' => 'https://mizan.com',
            ],
            [
                'name' => 'Bentang Pustaka',
                'address' => 'Jl. Plemburan No. 1, Sleman, DI Yogyakarta 55284',
                'phone' => '(0274) 889248',
                'email' => 'redaksi@bentangpustaka.com',
                'website' => 'https://bentangpustaka.com',
            ],
            [
                'name' => 'Penerbit Erlangga',
                'address' => 'Jl. H. Baping Raya No. 100, Ciracas, Jakarta Timur 13740',
                'phone' => '(021) 8717006',
                'email' => 'support@erlangga.co.id',
                'website' => 'https://www.erlangga.co.id',
            ],
            [
                'name' => 'Penerbit Informatika',
                'address' => 'Jl. Buah Batu No. 107, Bandung 40265',
                'phone' => '(022) 7317812',
                'email' => 'info@biobs.com',
                'website' => 'https://informatika-bandung.com',
            ],
            [
                'name' => 'Kepustakaan Populer Gramedia',
                'address' => 'Jl. Palmerah Barat 29-37, Jakarta Pusat 10270',
                'phone' => '(021) 53650111',
                'email' => 'redaksi@kpg.co.id',
                'website' => 'https://www.penerbitkpg.id',
            ],
        ];

        foreach ($publishers as $item) {
            Publisher::updateOrCreate(
                ['name' => $item['name']],
                [
                    'address' => $item['address'],
                    'phone' => $item['phone'],
                    'email' => $item['email'],
                    'website' => $item['website'],
                ]
            );
        }
    }
}
