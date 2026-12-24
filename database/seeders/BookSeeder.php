<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');
        $authors = Author::pluck('id', 'name');
        $publishers = Publisher::pluck('id', 'name');

        $fallbackCategoryId = $categories->first() ?? Category::create(['name' => 'Umum', 'slug' => 'umum'])->id;
        $fallbackAuthorId = $authors->first() ?? Author::create(['name' => 'Penulis Umum'])->id;
        $fallbackPublisherId = $publishers->first() ?? Publisher::create(['name' => 'Penerbit Umum'])->id;

        $books = [
            [
                'title' => 'Laskar Pelangi',
                'category' => 'Sastra Indonesia',
                'author' => 'Andrea Hirata',
                'publisher' => 'Bentang Pustaka',
                'isbn' => '978-979-3062-79-2',
                'publication_year' => 2005,
                'pages' => 529,
                'language' => 'Indonesia',
                'shelf_location' => 'RAK-S1',
                'synopsis' => 'Kisah perjuangan sepuluh anak Belitung menempuh pendidikan di SD Muhammadiyah yang penuh keterbatasan.',
            ],
            [
                'title' => 'Sang Pemimpi',
                'category' => 'Sastra Indonesia',
                'author' => 'Andrea Hirata',
                'publisher' => 'Bentang Pustaka',
                'isbn' => '978-979-3062-92-1',
                'publication_year' => 2006,
                'pages' => 292,
                'language' => 'Indonesia',
                'shelf_location' => 'RAK-S1',
                'synopsis' => 'Kelanjutan kisah Ikal, Arai, dan Jimbron mengejar mimpi kuliah hingga ke Eropa.',
            ],
            [
                'title' => 'Bumi Manusia',
                'category' => 'Sejarah',
                'author' => 'Pramoedya Ananta Toer',
                'publisher' => 'Kepustakaan Populer Gramedia',
                'isbn' => '978-979-9731-23-4',
                'publication_year' => 2005,
                'pages' => 535,
                'language' => 'Indonesia',
                'shelf_location' => 'RAK-H1',
                'synopsis' => 'Roman sejarah awal kebangkitan nasional Indonesia melalui tokoh Minke di masa kolonial Hindia Belanda.',
            ],
            [
                'title' => 'Anak Semua Bangsa',
                'category' => 'Sejarah',
                'author' => 'Pramoedya Ananta Toer',
                'publisher' => 'Kepustakaan Populer Gramedia',
                'isbn' => '978-979-9731-24-1',
                'publication_year' => 2006,
                'pages' => 539,
                'language' => 'Indonesia',
                'shelf_location' => 'RAK-H1',
                'synopsis' => 'Bagian kedua Tetralogi Buru yang menyoroti kesadaran sosial dan perlawanan terhadap ketidakadilan.',
            ],
            [
                'title' => 'Hujan',
                'category' => 'Sastra Indonesia',
                'author' => 'Tere Liye',
                'publisher' => 'Gramedia Pustaka Utama',
                'isbn' => '978-602-03-2478-4',
                'publication_year' => 2016,
                'pages' => 320,
                'language' => 'Indonesia',
                'shelf_location' => 'RAK-S2',
                'synopsis' => 'Kisah persahabatan, cinta, dan kenangan Lail dan Esok di tengah bencana alam masa depan.',
            ],
            [
                'title' => 'Pulang',
                'category' => 'Ekonomi & Bisnis',
                'author' => 'Tere Liye',
                'publisher' => 'Gramedia Pustaka Utama',
                'isbn' => '978-602-03-1990-2',
                'publication_year' => 2015,
                'pages' => 400,
                'language' => 'Indonesia',
                'shelf_location' => 'RAK-E1',
                'synopsis' => 'Perjalanan Bujang menapaki dunia keuangan bayangan dan makna pulang yang sesungguhnya.',
            ],
            [
                'title' => 'Filosofi Kopi',
                'category' => 'Sastra Indonesia',
                'author' => 'Dewi Lestari',
                'publisher' => 'Bentang Pustaka',
                'isbn' => '978-602-291-123-4',
                'publication_year' => 2012,
                'pages' => 144,
                'language' => 'Indonesia',
                'shelf_location' => 'RAK-S2',
                'synopsis' => 'Kumpulan cerita pendek dan prosa tentang pencarian makna hidup melalui secangkir kopi.',
            ],
            [
                'title' => 'Perahu Kertas',
                'category' => 'Pendidikan & Psikologi',
                'author' => 'Dewi Lestari',
                'publisher' => 'Bentang Pustaka',
                'isbn' => '978-979-1227-78-0',
                'publication_year' => 2009,
                'pages' => 444,
                'language' => 'Indonesia',
                'shelf_location' => 'RAK-P1',
                'synopsis' => 'Kisah Kugy dan Keenan dalam menemukan jati diri, impian seni, dan persahabatan.',
            ],
            [
                'title' => 'Cantik Itu Luka',
                'category' => 'Sastra Indonesia',
                'author' => 'Eka Kurniawan',
                'publisher' => 'Gramedia Pustaka Utama',
                'isbn' => '978-602-03-1258-3',
                'publication_year' => 2004,
                'pages' => 520,
                'language' => 'Indonesia',
                'shelf_location' => 'RAK-S3',
                'synopsis' => 'Kisah epik keluarga Dewi Ayu yang memadukan sejarah Indonesia dengan realisme magis.',
            ],
            [
                'title' => 'Clean Code: Panduan Kode Bersih',
                'category' => 'Teknologi Informasi',
                'author' => 'Robert C. Martin',
                'publisher' => 'Penerbit Informatika',
                'isbn' => '978-0-13-235088-4',
                'publication_year' => 2008,
                'pages' => 464,
                'language' => 'Inggris',
                'shelf_location' => 'RAK-T1',
                'synopsis' => 'Panduan praktis menulis kode perangkat lunak yang bersih, mudah dibaca, dan mudah dirawat.',
            ],
            [
                'title' => 'Clean Architecture: Arsitektur Perangkat Lunak',
                'category' => 'Teknologi Informasi',
                'author' => 'Robert C. Martin',
                'publisher' => 'Penerbit Informatika',
                'isbn' => '978-0-13-449416-6',
                'publication_year' => 2017,
                'pages' => 432,
                'language' => 'Inggris',
                'shelf_location' => 'RAK-T1',
                'synopsis' => 'Prinsip perancangan arsitektur sistem perangkat lunak yang modular, teruji, dan tahan perubahan.',
            ],
            [
                'title' => 'Sapiens: Riwayat Singkat Umat Manusia',
                'category' => 'Sains & Matematika',
                'author' => 'Yuval Noah Harari',
                'publisher' => 'Kepustakaan Populer Gramedia',
                'isbn' => '978-602-424-416-3',
                'publication_year' => 2017,
                'pages' => 525,
                'language' => 'Indonesia',
                'shelf_location' => 'RAK-M1',
                'synopsis' => 'Tinjauan sejarah evolusi manusia dari revolusi kognitif hingga era modern.',
            ],
        ];

        foreach ($books as $item) {
            $slug = Str::slug($item['title']);

            Book::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categories[$item['category']] ?? $fallbackCategoryId,
                    'author_id' => $authors[$item['author']] ?? $fallbackAuthorId,
                    'publisher_id' => $publishers[$item['publisher']] ?? $fallbackPublisherId,
                    'title' => $item['title'],
                    'isbn' => $item['isbn'],
                    'publication_year' => $item['publication_year'],
                    'pages' => $item['pages'],
                    'language' => $item['language'],
                    'shelf_location' => $item['shelf_location'],
                    'synopsis' => $item['synopsis'],
                ]
            );
        }
    }
}
