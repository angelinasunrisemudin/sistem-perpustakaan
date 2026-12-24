<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Teknologi Informasi',
                'description' => 'Buku pemrograman, jaringan komputer, kecerdasan buatan, dan rekayasa perangkat lunak.',
            ],
            [
                'name' => 'Sastra Indonesia',
                'description' => 'Novel, kumpulan cerpen, puisi, dan karya sastra klasik maupun modern Indonesia.',
            ],
            [
                'name' => 'Sains & Matematika',
                'description' => 'Referensi fisika, kimia, biologi, astronomi, serta matematika terapan dan murni.',
            ],
            [
                'name' => 'Sejarah',
                'description' => 'Kajian sejarah Nusantara, peradaban dunia, biografi tokoh, dan arsip historis.',
            ],
            [
                'name' => 'Ekonomi & Bisnis',
                'description' => 'Manajemen, kewirausahaan, akuntansi, keuangan, dan strategi pemasaran modern.',
            ],
            [
                'name' => 'Pendidikan & Psikologi',
                'description' => 'Metodologi pembelajaran, pengembangan diri, dan psikologi perkembangan.',
            ],
        ];

        foreach ($categories as $item) {
            $slug = Str::slug($item['name']);

            Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                ]
            );
        }
    }
}
