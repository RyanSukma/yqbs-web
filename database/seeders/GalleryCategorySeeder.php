<?php

namespace Database\Seeders;

use App\Models\GalleryCategory;
use Illuminate\Database\Seeder;

class GalleryCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Fasilitas', 'slug' => 'fasilitas', 'sort_order' => 1],
            ['name' => 'Kegiatan', 'slug' => 'kegiatan', 'sort_order' => 2],
            ['name' => 'Lingkungan', 'slug' => 'lingkungan', 'sort_order' => 3],
        ];

        foreach ($categories as $cat) {
            GalleryCategory::updateOrCreate(
                ['slug' => $cat['slug']],
                ['name' => $cat['name'], 'sort_order' => $cat['sort_order']]
            );
        }
    }
}
