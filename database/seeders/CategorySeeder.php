<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Wisata Alam',
                'slug' => 'wisata-alam',
                'icon' => 'mountain',
                'description' => 'Pegunungan, kawah vulkanik, air terjun, dan taman nasional yang memukau.',
            ],
            [
                'name' => 'Pantai & Bahari',
                'slug' => 'pantai-bahari',
                'icon' => 'waves',
                'description' => 'Pantai pasir putih, terumbu karang, dan pesona laut Nusantara.',
            ],
            [
                'name' => 'Budaya & Sejarah',
                'slug' => 'budaya-sejarah',
                'icon' => 'landmark',
                'description' => 'Candi bersejarah, keraton, museum, dan desa adat tradisional.',
            ],
            [
                'name' => 'Taman Rekreasi',
                'slug' => 'taman-rekreasi',
                'icon' => 'sparkles',
                'description' => 'Wahana keluarga, taman bermain tematik, dan destinasi liburan seru.',
            ],
            [
                'name' => 'Wisata Edukasi',
                'slug' => 'wisata-edukasi',
                'icon' => 'book-open',
                'description' => 'Kebun raya, konservasi satwa, sains interaktif, dan agrowisata.',
            ],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                array_merge($category, ['is_active' => true])
            );
        }
    }
}
