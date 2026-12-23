<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\GalleryCategory;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fasilitas = GalleryCategory::where('slug', 'fasilitas')->first();
        $kegiatan = GalleryCategory::where('slug', 'kegiatan')->first();
        $lingkungan = GalleryCategory::where('slug', 'lingkungan')->first();

        $items = [
            // Fasilitas
            [
                'gallery_category_id' => $fasilitas?->id,
                'title' => 'Masjid Jami\' Pondok Pesantren',
                'description' => 'Pusat ibadah shalat berjamaah, halaqah tahfidz, dan kajian kitab kuning.',
                'image_path' => 'images/masjid-alwaq.jpg',
                'thumbnail_path' => 'images/masjid-alwaq.jpg',
                'sort_order' => 1,
                'is_published' => true,
            ],
            [
                'gallery_category_id' => $fasilitas?->id,
                'title' => 'Gedung Asrama Santri yang Nyaman',
                'description' => 'Asrama representatif yang menunjang istirahat dan kemandirian santri.',
                'image_path' => 'images/placeholders/fasilitas-asrama.svg',
                'thumbnail_path' => 'images/placeholders/fasilitas-asrama.svg',
                'sort_order' => 2,
                'is_published' => true,
            ],
            [
                'gallery_category_id' => $fasilitas?->id,
                'title' => 'Ruang Perpustakaan & Kitab Turats',
                'description' => 'Koleksi ribuan kitab salaf, mushaf Al-Qur\'an, dan literatur Islam.',
                'image_path' => 'images/placeholders/fasilitas-perpustakaan.svg',
                'thumbnail_path' => 'images/placeholders/fasilitas-perpustakaan.svg',
                'sort_order' => 3,
                'is_published' => true,
            ],

            // Kegiatan
            [
                'gallery_category_id' => $kegiatan?->id,
                'title' => 'Halaqah Setoran Tahfidz Ba\'da Shubuh',
                'description' => 'Suasana santri menyetorkan hafalan Al-Qur\'an kepada dewan asatidz.',
                'image_path' => 'images/placeholders/kegiatan-halaqah.svg',
                'thumbnail_path' => 'images/placeholders/kegiatan-halaqah.svg',
                'sort_order' => 4,
                'is_published' => true,
            ],
            [
                'gallery_category_id' => $kegiatan?->id,
                'title' => 'Haflah Khotmil Qur\'an Akbar',
                'description' => 'Momen khidmat wisuda santri yang telah menyelesaikan hafalan 30 juz.',
                'image_path' => 'images/placeholders/kegiatan-haflah.svg',
                'thumbnail_path' => 'images/placeholders/kegiatan-haflah.svg',
                'sort_order' => 5,
                'is_published' => true,
            ],

            // Lingkungan
            [
                'gallery_category_id' => $lingkungan?->id,
                'title' => 'Lingkungan Kompleks Pondok Asri & Hijau',
                'description' => 'Area pondok dengan taman yang sejuk dan tenang untuk muraja\'ah hafalan.',
                'image_path' => 'images/placeholders/lingkungan-pondok.svg',
                'thumbnail_path' => 'images/placeholders/lingkungan-pondok.svg',
                'sort_order' => 6,
                'is_published' => true,
            ],
        ];

        foreach ($items as $item) {
            if ($item['gallery_category_id']) {
                Gallery::updateOrCreate(
                    [
                        'gallery_category_id' => $item['gallery_category_id'],
                        'title' => $item['title'],
                    ],
                    $item
                );
            }
        }
    }
}
