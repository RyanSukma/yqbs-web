<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::first() ?? User::factory()->create();

        $posts = [
            [
                'title' => "Peringatan Haflah Akhirussanah & Khotmil Qur'an Ke-15 Berjalan Khidmat",
                'slug' => 'peringatan-haflah-akhirussanah-khotmil-quran-ke-15',
                'excerpt' => "Sebanyak 45 santri diwisuda tahfidz 30 juz dalam gelaran Haflah Akhirussanah dan Wisuda Akbar Yanbu'ul Quran 1 Pati tahun ini. (Contoh data awal, perbarui via Admin)",
                'content' => <<<'HTML'
<p class="text-stone-700 leading-relaxed mb-4">
    Alhamdulillah, Pondok Pesantren Yanbu'ul Quran 1 Pati telah sukses menyelenggarakan Haflah Akhirussanah dan Wisuda Akbar Khotmil Qur'an ke-15 yang dihadiri ribuan wali santri, para kiai, serta tokoh masyarakat Kabupaten Pati.
</p>
<p class="text-stone-700 leading-relaxed mb-4">
    Dalam mau'izhah hasanah-nya, Pengasuh berpesan kepada para wisudawan agar senantiasa menjaga hafalannya dengan terus muraja'ah, mengamalkan akhlak Qur'ani di manapun berada, serta senantiasa tawadhu' dalam menuntut ilmu lanjutan.
</p>
HTML,
                'thumbnail_path' => null,
                'status' => 'published',
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Sosialisasi Alur Penerimaan Santri Baru (PSB) Tahun Ajaran Mendatang',
                'slug' => 'sosialisasi-alur-penerimaan-santri-baru-psb',
                'excerpt' => "Informasi penting mengenai jadwal, persyaratan berkas, dan tahapan seleksi tes baca Al-Qur'an bagi calon santri. (Contoh data awal, perbarui via Admin)",
                'content' => <<<'HTML'
<p class="text-stone-700 leading-relaxed mb-4">
    Pondok Pesantren Yanbu'ul Quran 1 Pati membuka pendaftaran santri baru untuk jenjang Tahfidz dan Diniyah. Mengingat keterbatasan kuota asrama, seluruh calon santri diwajibkan mengikuti tahapan seleksi baca Al-Qur'an dan wawancara orang tua.
</p>
<h3 class="text-xl font-semibold text-primary-800 mb-2">Jadwal Penting:</h3>
<ul class="list-disc list-inside text-stone-700 space-y-1 mb-4">
    <li>Gelombang 1: Pendaftaran dibuka secara berkala melalui sekretariat pondok.</li>
    <li>Materi Tes: Kelancaran membaca Al-Qur'an (tajwid & makhraj), tes hafalan surat pendek, serta tes kepribadian.</li>
</ul>
HTML,
                'thumbnail_path' => null,
                'status' => 'published',
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Kajian Rutin Kitab Kuning Bersama Pengasuh Setiap Malam Ahad',
                'slug' => 'kajian-rutin-kitab-kuning-bersama-pengasuh',
                'excerpt' => 'Kajian kitab Bidayatul Hidayah dan Fathul Qorib terbuka untuk umum dan wali santri di Masjid Pondok. (Contoh data awal, perbarui via Admin)',
                'content' => <<<'HTML'
<p class="text-stone-700 leading-relaxed mb-4">
    Sebagai bagian dari khidmah keilmuan kepada masyarakat sekitar, Yanbu'ul Quran 1 Pati secara istiqamah mengadakan pengajian umum kitab kuning setiap malam Ahad ba'da Maghrib bertempat di Masjid Jami' Pondok Pesantren.
</p>
HTML,
                'thumbnail_path' => null,
                'status' => 'published',
                'published_at' => now()->subDays(14),
            ],
            [
                'title' => 'Draft Pengumuman Jadwal Ujian Manzil dan Tasmi\' Santri Semester Genap',
                'slug' => 'draft-pengumuman-jadwal-ujian-manzil-tasmi-santri',
                'excerpt' => "Jadwal tentatif pelaksanaan tasmi' akbar santri tahfidz semester genap. (Contoh data awal, perbarui via Admin)",
                'content' => '<p class="text-stone-700">Jadwal detail sedang dalam tahap penyusunan oleh dewan asatidz tahfidz.</p>',
                'thumbnail_path' => null,
                'status' => 'draft',
                'published_at' => null,
            ],
            [
                'title' => 'Draft Laporan Renovasi Asrama Santri dan Penambahan Ruang Belajar',
                'slug' => 'draft-laporan-renovasi-asrama-santri',
                'excerpt' => 'Progres pembangunan fasilitas gedung asrama baru untuk kenyamanan belajar santri. (Contoh data awal, perbarui via Admin)',
                'content' => '<p class="text-stone-700">Dokumentasi progres renovasi dan rincian pembangunan sarana prasarana.</p>',
                'thumbnail_path' => null,
                'status' => 'draft',
                'published_at' => null,
            ],
        ];

        foreach ($posts as $postData) {
            Post::updateOrCreate(
                ['slug' => $postData['slug']],
                array_merge($postData, ['user_id' => $admin->id])
            );
        }
    }
}
