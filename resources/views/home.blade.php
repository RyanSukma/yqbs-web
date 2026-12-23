@extends('layouts.app')

<x-meta-tags
    :title="$settings['school_name'] ?? 'Yanbu\'ul Quran 1 Pati'"
    :description="$settings['hero_subtitle'] ?? 'Pondok Pesantren Tahfidzul Qur\'an Yanbu\'ul Quran 1 Pati Jawa Tengah'"
/>

@section('content')

@php
    $resolveSettingImage = function (?string $value, string $fallback): string {
        if (! filled($value)) {
            return asset($fallback);
        }

        if (\Illuminate\Support\Str::startsWith($value, ['http://', 'https://'])) {
            return $value;
        }

        $normalized = ltrim($value, '/');
        if (\Illuminate\Support\Str::startsWith($normalized, 'images/')) {
            return asset($normalized);
        }

        return asset('storage/' . $normalized);
    };

    $heroImageUrl = $resolveSettingImage($settings['hero_image'] ?? null, 'images/masjid-alwaq.jpg');
    $sambutanImageUrl = $resolveSettingImage($settings['sambutan_image'] ?? null, 'images/placeholders/sambutan.svg');

    $waNumber = $settings['whatsapp_number'] ?? '6281234567890';
    $waHref = 'https://wa.me/' . $waNumber . '?text=' . urlencode($settings['whatsapp_default_message'] ?? "Assalamu'alaikum, saya ingin berkonsultasi mengenai pendaftaran santri baru.");

    $stats = [
        ['value' => filled($settings['stat_students'] ?? null) ? $settings['stat_students'] : '[REAL DATA]', 'label' => 'Santri aktif mukim'],
        ['value' => filled($settings['stat_teachers'] ?? null) ? $settings['stat_teachers'] : '[REAL DATA]', 'label' => 'Dewan asatidz & murobbi'],
        ['value' => filled($settings['stat_programs'] ?? null) ? $settings['stat_programs'] : '[REAL DATA]', 'label' => 'Program pembinaan & kitab'],
        ['value' => filled($settings['stat_alumni'] ?? null) ? $settings['stat_alumni'] : '[REAL DATA]', 'label' => 'Alumni terdata'],
    ];
    $hasPlaceholderStats = collect($stats)->contains(fn ($item) => $item['value'] === '[REAL DATA]');
@endphp

<section class="relative bg-[#FAF9F5] border-b border-stone-200 py-12 lg:py-20 overflow-hidden">
    <svg aria-hidden="true"
         viewBox="0 0 1200 600"
         fill="none"
         preserveAspectRatio="xMidYMid slice"
         class="absolute inset-0 w-full h-full pointer-events-none opacity-[0.07] text-primary-800">
        <path d="M-80 540 C240 410 420 260 600 180 C780 100 960 60 1280 -40" stroke="currentColor" stroke-width="1.2"/>
        <path d="M-80 590 C260 460 450 310 640 230 C820 155 1000 110 1280 20" stroke="currentColor" stroke-width="1.2"/>
        <path d="M-40 640 C300 520 490 365 690 285 C860 215 1030 175 1280 90" stroke="currentColor" stroke-width="1.2"/>
        <path d="M80 650 C380 540 570 410 760 335 C920 270 1070 235 1280 165" stroke="currentColor" stroke-width="1.2"/>
    </svg>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

            <div class="lg:col-span-7 space-y-6 text-left">
                <p class="font-arabic text-2xl sm:text-3xl text-primary-800 leading-relaxed font-semibold" dir="rtl">
                    {{ $settings['arabic_name'] ?? 'مَعْهَدُ يَنْبُوْعِ الْقُرْآنِ ١ بَاتِي' }}
                </p>

                <h1 class="font-heading font-semibold text-[clamp(2.15rem,4.5vw,3.75rem)] text-stone-900 leading-[1.06] tracking-[-0.02em]">
                    {{ $settings['hero_title'] ?? "Pondok Pesantren Yanbu'ul Quran 1 Pati" }}
                </h1>

                <p class="text-base sm:text-lg text-stone-700 leading-[1.6] max-w-xl">
                    {{ $settings['hero_subtitle'] ?? "Lembaga pendidikan Islam berfokus pada tahfidzul Qur'an 30 juz, kajian kitab salaf, dan pendidikan formal berkarakter." }}
                </p>

                <div class="flex flex-wrap gap-3 pt-1">
                    <a href="{{ url('/akademik/tahfidz') }}"
                       class="min-h-11 px-6 inline-flex items-center gap-2 rounded-lg text-sm font-semibold text-white bg-primary-700 hover:bg-primary-800 active:bg-primary-900 transition-colors">
                        {{ $settings['hero_cta_text'] ?? 'Lihat Program Tahfidz' }}
                        <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                    <a href="{{ url('/kontak') }}"
                       class="min-h-11 px-6 inline-flex items-center rounded-lg text-sm font-semibold text-stone-800 bg-white border border-stone-300 hover:bg-stone-100 active:bg-stone-200 transition-colors">
                        Jadwalkan Kunjungan
                    </a>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-3 gap-5 pt-6 border-t border-stone-300">
                    <div>
                        <dt class="text-sm font-semibold text-primary-800">Talaqqi bersanad 30 juz</dt>
                        <dd class="text-xs text-stone-600 leading-relaxed mt-1">Setoran sabaq harian dan muraja'ah terstruktur hingga mutqin.</dd>
                    </div>
                    <div class="sm:border-l sm:border-stone-300 sm:pl-5">
                        <dt class="text-sm font-semibold text-primary-800">Turats kitab salaf</dt>
                        <dd class="text-xs text-stone-600 leading-relaxed mt-1">Kajian fiqih, nahwu, sharaf, tauhid, dan akhlaq Ahlussunnah.</dd>
                    </div>
                    <div class="sm:border-l sm:border-stone-300 sm:pl-5">
                        <dt class="text-sm font-semibold text-primary-800">Madrasah formal Kemenag</dt>
                        <dd class="text-xs text-stone-600 leading-relaxed mt-1">Kurikulum terpadu berijazah resmi untuk jenjang lanjutan.</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-5">
                <figure class="relative rounded-lg overflow-hidden border border-stone-300 bg-primary-950 aspect-[4/3] lg:aspect-[4/5]" x-data="{ imgError: false }">
                    <img x-show="!imgError"
                         x-on:error="imgError = true"
                         src="{{ $heroImageUrl }}"
                         alt="Masjid dan Kompleks Pondok Pesantren Yanbu'ul Quran 1 Pati"
                         width="1920"
                         height="1079"
                         fetchpriority="high"
                         decoding="async"
                         class="w-full h-full object-cover">
                    <div x-cloak x-show="imgError" class="w-full h-full flex items-center justify-center p-6 text-center bg-primary-900">
                        <span class="text-sm text-stone-200">Foto kompleks masjid tidak dapat dimuat.</span>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-primary-950/90 via-primary-950/35 to-transparent pointer-events-none"></div>
                    <figcaption class="absolute bottom-0 left-0 right-0 p-5 text-white">
                        <span class="block text-xs font-semibold text-secondary-300">Kompleks Ma'had</span>
                        <span class="block text-sm font-medium text-white mt-0.5">Lingkungan asri untuk menghafal Al-Qur'an dan mengkaji ilmu</span>
                    </figcaption>
                </figure>
            </div>

        </div>
    </div>
</section>

<section class="py-12 lg:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div class="space-y-1.5">
                <span class="block text-sm font-semibold text-primary-700">Kurikulum &amp; Pendidikan</span>
                <h2 class="font-heading font-semibold text-2xl sm:text-3xl lg:text-4xl text-stone-900 tracking-tight">
                    Program Pendidikan Pesantren
                </h2>
            </div>
            <a href="{{ url('/akademik/tahfidz') }}"
               class="min-h-11 inline-flex items-center text-sm font-semibold text-primary-700 hover:text-primary-900 underline underline-offset-4 shrink-0">
                Semua program akademik
            </a>
        </div>

        @if($featuredPrograms->isNotEmpty())
            @php
                $flagshipProgram = $featuredPrograms->first();
                $supportingPrograms = $featuredPrograms->slice(1);
            @endphp
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <article class="surface-dark lg:col-span-7 bg-primary-900 text-white rounded-lg border border-primary-800 p-6 sm:p-8 flex flex-col justify-between gap-8">
                    <div class="space-y-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-primary-800 text-secondary-300 border border-primary-700">
                                Program utama: {{ ucfirst($flagshipProgram->type) }}
                            </span>
                        </div>
                        <h3 class="font-heading font-semibold text-2xl sm:text-3xl text-white leading-tight tracking-tight">
                            {{ $flagshipProgram->title }}
                        </h3>
                        <p class="text-base text-stone-200 leading-[1.6] max-w-xl">
                            {{ $flagshipProgram->summary }}
                        </p>
                    </div>
                    <div class="pt-4 border-t border-primary-800 flex flex-wrap items-center justify-between gap-4">
                        <span class="text-xs text-stone-300">Pembinaan harian bersama dewan asatidz tahfidz.</span>
                        <a href="{{ url('/akademik/' . $flagshipProgram->type) }}"
                           class="min-h-11 px-5 inline-flex items-center rounded-lg text-sm font-semibold bg-white text-primary-900 hover:bg-stone-100 transition-colors">
                            Lihat silabus {{ ucfirst($flagshipProgram->type) }}
                        </a>
                    </div>
                </article>

                @if($supportingPrograms->isNotEmpty())
                    <div class="lg:col-span-5 rounded-lg border border-stone-200 bg-[#FAF9F5] divide-y divide-stone-200 flex flex-col">
                        @foreach($supportingPrograms as $program)
                            <article class="p-6 flex-1 flex flex-col justify-between gap-4">
                                <div class="space-y-2">
                                    <span class="inline-block px-2 py-0.5 rounded-md text-xs font-semibold bg-white text-primary-800 border border-stone-300">
                                        {{ ucfirst($program->type) }}
                                    </span>
                                    <h3 class="font-heading font-semibold text-lg text-stone-900 leading-snug">
                                        {{ $program->title }}
                                    </h3>
                                    <p class="text-sm text-stone-700 leading-relaxed">
                                        {{ $program->summary }}
                                    </p>
                                </div>
                                <a href="{{ url('/akademik/' . $program->type) }}"
                                   class="min-h-10 inline-flex items-center text-sm font-semibold text-primary-700 hover:text-primary-900 underline underline-offset-4 self-start">
                                    Lihat kurikulum {{ ucfirst($program->type) }}<span class="sr-only">: {{ $program->title }}</span>
                                </a>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <div class="rounded-lg border border-stone-200 bg-[#FAF9F5] p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <p class="font-heading font-semibold text-base text-stone-900">Data program pendidikan belum dipublikasikan.</p>
                    <p class="text-sm text-stone-700">Pengurus pondok dapat menambahkannya melalui Admin, atau hubungi sekretariat untuk rincian kurikulum terbaru.</p>
                </div>
                <a href="{{ url('/kontak') }}"
                   class="min-h-11 px-5 shrink-0 inline-flex items-center rounded-lg text-sm font-semibold border border-primary-700 text-primary-700 bg-white hover:bg-primary-50 transition-colors">
                    Hubungi Sekretariat
                </a>
            </div>
        @endif
    </div>
</section>

<section class="py-12 lg:py-20 bg-[#FAF9F5] border-y border-stone-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

            <div class="lg:col-span-4">
                <figure class="relative rounded-lg overflow-hidden border border-stone-300 bg-primary-900 aspect-[4/5] max-w-sm mx-auto lg:max-w-none" x-data="{ imgError: false }">
                    <img x-show="!imgError"
                         x-on:error="imgError = true"
                         src="{{ $sambutanImageUrl }}"
                         alt="Ilustrasi mushaf untuk Sambutan Pengasuh Yanbu'ul Quran 1 Pati"
                         width="800"
                         height="1000"
                         loading="lazy"
                         decoding="async"
                         class="w-full h-full object-cover">
                    <div x-cloak x-show="imgError" class="w-full h-full flex items-center justify-center p-6 text-center bg-primary-900">
                        <span class="text-sm text-stone-200">Foto sambutan pengasuh belum tersedia.</span>
                    </div>
                </figure>
            </div>

            <div class="lg:col-span-8 space-y-6">
                <div class="space-y-1.5">
                    <span class="block text-sm font-semibold text-primary-700">Sambutan Pengasuh</span>
                    <h2 class="font-heading font-semibold text-2xl sm:text-3xl lg:text-4xl text-stone-900 leading-tight tracking-tight">
                        Mendidik Generasi Hafizh yang Mengamalkan Ilmu &amp; Menjaga Adab
                    </h2>
                </div>

                @if($sambutan?->content)
                    <div class="prose-content text-base max-w-none">
                        {!! $sambutan->content !!}
                    </div>
                @else
                    <p class="text-stone-700 text-base leading-[1.65]">
                        Pondok Pesantren Yanbu'ul Quran 1 Pati membina generasi penghafal Al-Qur'an yang mutqin, menguasai ilmu syar'i salaf, serta memiliki adab tawadhu dalam kehidupan bermasyarakat.
                    </p>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 border border-stone-300 rounded-lg overflow-hidden bg-white divide-y sm:divide-y-0">
                    @foreach([
                        'Bimbingan talaqqi bersanad',
                        'Kajian kitab kuning salaf',
                        'Lingkungan asrama asri & beradab',
                        'Ijazah resmi Kemenag RI',
                    ] as $idx => $item)
                        <div class="px-4 py-3.5 text-sm font-medium text-stone-800 {{ $idx >= 2 ? 'sm:border-t sm:border-stone-200' : '' }} {{ $idx % 2 === 1 ? 'sm:border-l sm:border-stone-200' : '' }}">
                            {{ $item }}
                        </div>
                    @endforeach
                </div>

                <div class="pt-1">
                    <a href="{{ url('/profil/sejarah') }}"
                       class="min-h-11 px-5 inline-flex items-center rounded-lg text-sm font-semibold text-primary-800 bg-white border border-stone-300 hover:bg-stone-100 transition-colors">
                        Baca sejarah pendirian pondok
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="surface-dark bg-primary-950 text-white py-12 lg:py-20 border-b border-primary-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-8 space-y-1.5">
            <span class="block text-sm font-semibold text-secondary-300">Khidmah &amp; Data Lembaga</span>
            <h2 class="font-heading font-semibold text-2xl sm:text-3xl text-white tracking-tight">
                Yanbu'ul Quran 1 Pati dalam Angka
            </h2>
        </div>

        <dl class="grid grid-cols-2 lg:grid-cols-4 border border-primary-800 rounded-lg overflow-hidden bg-primary-900/60 divide-y lg:divide-y-0 lg:divide-x divide-primary-800">
            @foreach($stats as $idx => $s)
                <div class="p-6 {{ $idx % 2 === 1 ? 'border-l border-primary-800 lg:border-l-0' : '' }}">
                    <dd class="font-heading font-semibold text-2xl sm:text-3xl text-secondary-300 tracking-tight">
                        {{ $s['value'] }}
                    </dd>
                    <dt class="text-xs sm:text-sm text-stone-200 mt-1.5">
                        {{ $s['label'] }}
                    </dt>
                </div>
            @endforeach
        </dl>

        @if($hasPlaceholderStats)
            <p class="mt-3 text-xs text-stone-300">
                Catatan data: nilai bertanda <span class="text-secondary-300 font-semibold">[REAL DATA]</span> adalah placeholder sampai angka resmi pondok diperbarui melalui Admin (Pengaturan Situs).
            </p>
        @endif

        <div class="mt-12 pt-12 border-t border-primary-800 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-3">
                <h2 class="font-heading font-semibold text-2xl sm:text-3xl text-white leading-tight tracking-tight">
                    Penerimaan Santri Baru (PSB) Yanbu'ul Quran 1 Pati
                </h2>
                <p class="text-stone-300 text-sm sm:text-base leading-[1.6] max-w-2xl">
                    Konsultasikan persyaratan berkas, ketersediaan kamar asrama tahfidz, dan jadwal tes baca Al-Qur'an langsung kepada sekretariat ma'had.
                </p>
            </div>
            <div class="lg:col-span-5 flex flex-wrap lg:justify-end gap-3">
                <a href="{{ $waHref }}"
                   target="_blank" rel="noopener"
                   class="min-h-11 px-6 inline-flex items-center justify-center rounded-lg text-sm font-semibold text-primary-950 bg-secondary-400 hover:bg-secondary-300 active:bg-secondary-500 transition-colors">
                    Daftar &amp; Konsultasi PSB
                </a>
                <a href="{{ url('/kontak') }}"
                   class="min-h-11 px-5 inline-flex items-center justify-center rounded-lg text-sm font-semibold text-stone-100 border border-primary-700 hover:bg-primary-900 transition-colors">
                    Alamat &amp; Peta Lokasi
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-12 lg:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
            <div class="space-y-1.5">
                <span class="block text-sm font-semibold text-primary-700">Warta Ma'had</span>
                <h2 class="font-heading font-semibold text-2xl sm:text-3xl lg:text-4xl text-stone-900 tracking-tight">
                    Kabar &amp; Pengumuman Terbaru
                </h2>
            </div>
            <a href="{{ url('/berita') }}"
               class="min-h-11 inline-flex items-center text-sm font-semibold text-primary-700 hover:text-primary-900 underline underline-offset-4 shrink-0">
                Arsip semua berita
            </a>
        </div>

        @if($latestPosts->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($latestPosts as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </div>
        @else
            <div class="rounded-lg border border-stone-200 bg-[#FAF9F5] p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <p class="font-heading font-semibold text-base text-stone-900">Belum ada berita atau pengumuman yang tayang.</p>
                    <p class="text-sm text-stone-700">Kabar kegiatan terbaru akan muncul di sini setelah dipublikasikan oleh editor pondok.</p>
                </div>
                <a href="{{ url('/kontak') }}"
                   class="min-h-11 px-5 shrink-0 inline-flex items-center rounded-lg text-sm font-semibold border border-primary-700 text-primary-700 bg-white hover:bg-primary-50 transition-colors">
                    Tanya Pengumuman ke Sekretariat
                </a>
            </div>
        @endif
    </div>
</section>

@endsection
