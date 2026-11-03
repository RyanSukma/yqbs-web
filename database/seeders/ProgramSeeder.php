<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $programs = [
            // Tahfidz
            [
                'type' => 'tahfidz',
                'title' => "Tahfidzul Qur'an 30 Juz Mutqin",
                'slug' => 'tahfidzul-quran-30-juz-mutqin',
                'summary' => "Program intensif menghafal Al-Qur'an 30 juz dengan standar kelulusan mutqin dan bimbingan talaqqi bersanad.",
                'description' => <<<'HTML'
<p class="text-gray-600 leading-relaxed mb-4">
    Program Tahfidzul Qur'an 30 Juz merupakan ruh dan program utama di Yanbu'ul Quran 1 Pati. Santri dibimbing secara intensif dalam halaqah tahfidz setiap hari dengan target capaian yang terukur.
</p>
<h3 class="text-xl font-bold text-primary-700 mb-2">Metode Pembelajaran:</h3>
<ul class="list-disc list-inside text-gray-600 space-y-2 mb-4">
    <li><strong>Sabaq (Setoran Baru):</strong> Penambahan hafalan baru setiap ba'da Shubuh dengan sistem talaqqi langsung kepada ustadz pembina.</li>
    <li><strong>Sabqi (Muraja'ah Hafalan Baru):</strong> Mengulang hafalan baru yang diperoleh dalam rentang waktu 1-2 juz terakhir.</li>
    <li><strong>Manzil (Muraja'ah Keseluruhan):</strong> Pengulangan hafalan lama secara rutin untuk menjaga keutuhan hafalan hingga 30 juz.</li>
    <li><strong>Tasmi' Akbar:</strong> Ujian memperdengarkan hafalan sekali duduk 5 juz, 10 juz, hingga 30 juz di depan dewan penguji.</li>
</ul>
HTML,
                'image_path' => null,
                'is_featured' => true,
                'sort_order' => 1,
                'is_published' => true,
            ],
            [
                'type' => 'tahfidz',
                'title' => "Tahsin & Tartil Qira'ah Sab'ah",
                'slug' => 'tahsin-tartil-qiraah-sabah',
                'summary' => "Penyempurnaan makharijul huruf, kaidah tajwid nazham Jazariyyah & Tuhfatul Athfal, serta pengenalan riwayat qira'ah.",
                'description' => <<<'HTML'
<p class="text-gray-600 leading-relaxed mb-4">
    Sebelum melangkah pada penambahan hafalan secara masif, setiap santri wajib menempuh program matrikulasi Tahsin dan Tartil Al-Qur'an guna memastikan pelafalan huruf dan sifat-sifatnya telah sesuai dengan kaidah tajwid yang sahih.
</p>
<p class="text-gray-600 leading-relaxed mb-4">
    Program ini merujuk pada sanad qira'ah Imam 'Ashim riwayat Hafsh thariq Asy-Syathibiyyah, disertai kajian matan tajwid klasik.
</p>
HTML,
                'image_path' => null,
                'is_featured' => false,
                'sort_order' => 2,
                'is_published' => true,
            ],

            // Kurikulum
            [
                'type' => 'kurikulum',
                'title' => 'Kurikulum Diniyah & Salafiyah',
                'slug' => 'kurikulum-diniyah-salafiyah',
                'summary' => 'Pembelajaran kitab-kitab turats salaf dalam bidang akidah, fiqih madzhab Syafi\'i, nahwu, shorof, dan akhlaq santri.',
                'description' => <<<'HTML'
<p class="text-gray-600 leading-relaxed mb-4">
    Guna mengimbangi hafalan Al-Qur'an dengan pemahaman syariat yang benar, kurikulum diniyah membekali santri dengan pengajian kitab kuning berjenjang dari tingkat Ibtidaiyah hingga 'Aliyah.
</p>
<h3 class="text-xl font-bold text-primary-700 mb-2">Materi Pokok:</h3>
<ul class="list-disc list-inside text-gray-600 space-y-2 mb-4">
    <li><strong>Fiqih:</strong> Safinatun Najah, Fathul Qorib, Fathul Mu'in.</li>
    <li><strong>Gramatika Arab:</strong> Jurumiyyah, 'Imrithi, Alfiyyah Ibnu Malik.</li>
    <li><strong>Akhlaq & Tasawuf:</strong> Ta'limul Muta'allim, Bidayatul Hidayah, Ihya' Ulumiddin (Mukhtashar).</li>
    <li><strong>Tauhid:</strong> 'Aqidatul 'Awam, Tijand Darari, Kifayatul 'Awam.</li>
</ul>
HTML,
                'image_path' => null,
                'is_featured' => true,
                'sort_order' => 3,
                'is_published' => true,
            ],
            [
                'type' => 'kurikulum',
                'title' => 'Pendidikan Formal Terpadu (Kemenag)',
                'slug' => 'pendidikan-formal-terpadu-kemenag',
                'summary' => 'Penyelenggaraan jenjang pendidikan formal berbasis kurikulum Kementerian Agama dengan ijazah resmi negara.',
                'description' => <<<'HTML'
<p class="text-gray-600 leading-relaxed mb-4">
    Santri mendapatkan pendidikan formal yang terintegrasi dengan jadwal kepesantrenan. Lulusan memiliki ijazah resmi yang diakui penuh untuk melanjutkan ke perguruan tinggi negeri, kedinasan, maupun kampus internasional.
</p>
HTML,
                'image_path' => null,
                'is_featured' => false,
                'sort_order' => 4,
                'is_published' => true,
            ],

            // Ekstrakurikuler
            [
                'type' => 'ekstrakurikuler',
                'title' => 'Muhadharah & Retorika Dakwah Tiga Bahasa',
                'slug' => 'muhadharah-retorika-dakwah-tiga-bahasa',
                'summary' => 'Latihan berpidato dan public speaking dalam Bahasa Arab, Bahasa Inggris, dan Bahasa Indonesia secara berkala.',
                'description' => <<<'HTML'
<p class="text-gray-600 leading-relaxed mb-4">
    Melatih santri agar percaya diri dan cakap menyampaikan pesan dakwah Islam yang rahmatan lil 'alamin di hadapan publik dengan gaya retorika yang santun dan bernas.
</p>
HTML,
                'image_path' => null,
                'is_featured' => true,
                'sort_order' => 5,
                'is_published' => true,
            ],
            [
                'type' => 'ekstrakurikuler',
                'title' => 'Seni Kaligrafi Islam & Hadrah Rebana',
                'slug' => 'seni-kaligrafi-islam-hadrah-rebana',
                'summary' => 'Pengembangan minat bakat seni penulisan mushaf kaligrafi khat riq\'ah, naskhi, tsuluts, serta grup rebana shalawat.',
                'description' => <<<'HTML'
<p class="text-gray-600 leading-relaxed mb-4">
    Wadah penyaluran bakat estetika islami melalui bimbingan seni khaththath profesional serta lantunan shalawat rebana klasik.
</p>
HTML,
                'image_path' => null,
                'is_featured' => false,
                'sort_order' => 6,
                'is_published' => true,
            ],
        ];

        foreach ($programs as $prog) {
            Program::updateOrCreate(
                ['slug' => $prog['slug']],
                $prog
            );
        }
    }
}
