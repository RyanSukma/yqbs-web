<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'sambutan-pengasuh',
                'title' => 'Sambutan Pengasuh Pondok Pesantren',
                'content' => <<<'HTML'
<p class="text-arabic text-2xl text-center text-primary-700 font-semibold mb-6">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</p>
<p class="text-lg leading-relaxed text-stone-800 mb-4">
    <strong>Assalamu'alaikum Warahmatullahi Wabarakatuh,</strong>
</p>
<p class="text-stone-700 leading-relaxed mb-4">
    Alhamdulillah, puji syukur senantiasa kita panjatkan ke hadirat Allah SWT atas limpahan rahmat, taufik, serta hidayah-Nya. Shalawat dan salam semoga tercurah limpahkan kepada junjungan kita Nabi Muhammad SAW, beserta keluarga, sahabat, dan pengikutnya hingga akhir zaman.
</p>
<p class="text-stone-700 leading-relaxed mb-4">
    Pondok Pesantren Yanbu'ul Quran 1 Pati hadir sebagai wujud ikhtiar dan khidmah kami dalam mendidik generasi muda Islam agar senantiasa dekat dengan Al-Qur'anul Karim. Melalui sistem pendidikan terpadu yang memadukan kedalaman hafalan Al-Qur'an (Tahfidz 30 Juz), penguasaan ilmu-ilmu syar'i berbasis kitab salaf (turats), serta adab dan akhlaqul karimah.
</p>
<p class="text-stone-700 leading-relaxed mb-4">
    Kami berkomitmen memberikan lingkungan pembinaan santri yang asri, kondusif, dan penuh kekeluargaan sehingga santri dapat tumbuh menjadi pribadi yang shalih, hafidz, berilmu luas, dan siap mengabdi untuk kemaslahatan umat dan bangsa.
</p>
<p class="text-stone-800 font-semibold mt-6">
    Wassalamu'alaikum Warahmatullahi Wabarakatuh,<br>
    <span class="text-primary-800">Pengasuh Pondok Pesantren Yanbu'ul Quran 1 Pati</span>
</p>
HTML
            ],
            [
                'slug' => 'sejarah',
                'title' => "Sejarah Berdirinya Yanbu'ul Quran 1 Pati",
                'content' => <<<'HTML'
<h2 class="text-2xl font-semibold text-stone-900 mb-4">Awal Mula Pendirian</h2>
<p class="text-stone-700 leading-relaxed mb-4">
    Pondok Pesantren Yanbu'ul Quran 1 Pati dirintis dengan niat tulus untuk melanjutkan sanad keilmuan dan tradisi tahfidzul Qur'an para masyaikh. Bermula dari sebuah majelis ta'lim dan halaqah tahfidz kecil, antusiasme masyarakat Pati dan sekitarnya yang mendambakan pendidikan Al-Qur'an intensif mendorong dibentuknya lembaga pondok pesantren yang tertata rapi dan terakreditasi.
</p>
<h2 class="text-2xl font-semibold text-stone-900 mb-4">Perkembangan & Transformasi</h2>
<p class="text-stone-700 leading-relaxed mb-4">
    Seiring berjalannya waktu, pondok terus berbenah baik dari segi fasilitas fisik, kurikulum pembinaan santri, maupun legalitas formal. Dengan bimbingan para dewan asatidz berkompeten dan dukungan para wali santri serta para muhibbin, kini Yanbu'ul Quran 1 Pati telah meluluskan santri-santri yang hafizh 30 juz dan melanjutkan kiprah di berbagai perguruan tinggi Islam ternama baik di dalam maupun luar negeri.
</p>
<blockquote class="border-l-4 border-primary-700 pl-4 italic text-stone-700 my-6">
    "خَيْرُكُمْ مَنْ تَعَلَّمَ الْقُرْآنَ وَعَلَّمَهُ" : Sebaik-baik kalian adalah orang yang belajar Al-Qur'an dan mengajarkannya. (HR. Bukhari)
</blockquote>
HTML
            ],
            [
                'slug' => 'visi-misi',
                'title' => 'Visi, Misi & Tujuan Lembaga',
                'content' => <<<'HTML'
<h2 class="text-2xl font-semibold text-stone-900 mb-4">Visi</h2>
<div class="p-6 bg-primary-50 rounded-lg border border-primary-200 mb-8">
    <p class="text-xl font-semibold text-primary-800 text-center">
        "Terwujudnya Generasi Qur'ani yang Hafizh 30 Juz, Berakhlak Mulia, Berilmu Amaliah, dan Berwawasan Global."
    </p>
</div>

<h2 class="text-2xl font-semibold text-stone-900 mb-4">Misi</h2>
<ul class="space-y-3 mb-8 list-none">
    <li class="flex items-start">
        <span class="inline-flex items-center justify-center h-6 w-6 rounded-md bg-primary-100 text-primary-800 text-sm font-semibold mr-3 mt-0.5 shrink-0">1</span>
        <span class="text-stone-700">Menyelenggarakan pembelajaran Tahfidzul Qur'an yang mutqin, bersanad, dan bertajwid dengan metode yang teruji.</span>
    </li>
    <li class="flex items-start">
        <span class="inline-flex items-center justify-center h-6 w-6 rounded-md bg-primary-100 text-primary-800 text-sm font-semibold mr-3 mt-0.5 shrink-0">2</span>
        <span class="text-stone-700">Menanamkan nilai-nilai adab santri, akhlaqul karimah, dan keteladanan salafus shalih dalam kehidupan sehari-hari.</span>
    </li>
    <li class="flex items-start">
        <span class="inline-flex items-center justify-center h-6 w-6 rounded-md bg-primary-100 text-primary-800 text-sm font-semibold mr-3 mt-0.5 shrink-0">3</span>
        <span class="text-stone-700">Mengembangkan kurikulum diniyah salafiyah yang mendalam guna memperkuat pemahaman tafsir, hadits, dan fiqih.</span>
    </li>
    <li class="flex items-start">
        <span class="inline-flex items-center justify-center h-6 w-6 rounded-md bg-primary-100 text-primary-800 text-sm font-semibold mr-3 mt-0.5 shrink-0">4</span>
        <span class="text-stone-700">Membekali santri dengan kecakapan berbahasa Arab dan Inggris, teknologi informasi, serta jiwa kepemimpinan mandiri.</span>
    </li>
</ul>

<h2 class="text-2xl font-semibold text-stone-900 mb-4">Tujuan Pendidikan</h2>
<p class="text-stone-700 leading-relaxed mb-4">
    Tujuan pokok pendidikan di Yanbu'ul Quran 1 Pati adalah mengantarkan santri mencapai derajat mutqin dalam hafalan Al-Qur'an, memiliki dasar keilmuan syar'i yang kokoh, mandiri dalam hidup berasrama, serta memiliki integritas moral tinggi sebagai teladan di masyarakat.
</p>
HTML
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['slug' => $page['slug']],
                ['title' => $page['title'], 'content' => $page['content']]
            );
        }
    }
}
