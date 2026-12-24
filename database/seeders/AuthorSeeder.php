<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $authors = [
            [
                'name' => 'Andrea Hirata',
                'nationality' => 'Indonesia',
                'birth_year' => 1967,
                'bio' => 'Novelis Indonesia asal Belitung yang dikenal luas melalui tetralogi Laskar Pelangi.',
            ],
            [
                'name' => 'Pramoedya Ananta Toer',
                'nationality' => 'Indonesia',
                'birth_year' => 1925,
                'bio' => 'Sastrawan terkemuka Indonesia penulis Tetralogi Buru yang karyanya diterjemahkan ke berbagai bahasa.',
            ],
            [
                'name' => 'Tere Liye',
                'nationality' => 'Indonesia',
                'birth_year' => 1979,
                'bio' => 'Penulis produktif Indonesia di genre fiksi remaja, petualangan, dan keluarga.',
            ],
            [
                'name' => 'Dewi Lestari',
                'nationality' => 'Indonesia',
                'birth_year' => 1976,
                'bio' => 'Penulis dan musisi Indonesia yang dikenal lewat serial Supernova dan Filosofi Kopi.',
            ],
            [
                'name' => 'Eka Kurniawan',
                'nationality' => 'Indonesia',
                'birth_year' => 1975,
                'bio' => 'Penulis Indonesia yang meraih pengakuan internasional melalui novel Cantik Itu Luka.',
            ],
            [
                'name' => 'Robert C. Martin',
                'nationality' => 'Amerika Serikat',
                'birth_year' => 1952,
                'bio' => 'Pakar rekayasa perangkat lunak dan penulis buku Clean Code serta Clean Architecture.',
            ],
            [
                'name' => 'Yuval Noah Harari',
                'nationality' => 'Israel',
                'birth_year' => 1976,
                'bio' => 'Sejarawan dan penulis buku populer Sapiens: Riwayat Singkat Umat Manusia.',
            ],
        ];

        foreach ($authors as $item) {
            Author::updateOrCreate(
                ['name' => $item['name']],
                [
                    'nationality' => $item['nationality'],
                    'birth_year' => $item['birth_year'],
                    'bio' => $item['bio'],
                ]
            );
        }
    }
}
