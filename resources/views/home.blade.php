@extends('layouts.app')

<x-meta-tags
    :title="$settings['school_name'] ?? 'Yanbu\'ul Quran 1 Pati'"
    :description="$settings['hero_subtitle'] ?? 'Pondok Pesantren Tahfidzul Qur\'an Yanbu\'ul Quran 1 Pati Jawa Tengah'"
/>

@section('content')

{{-- ============================================================
     1. HERO — Editorial Split: Teduh, Berwibawa & Bersih
     ============================================================ --}}
<section class="relative bg-[#FAF9F5] border-b border-stone-200/70 py-16 lg:py-24 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-center">

            {{-- Kolom Kiri: Teks & Identitas Ma'had --}}
            <div class="lg:col-span-7 space-y-6 text-left">

                {{-- Kaligrafi / Nama Bahasa Arab --}}
                <div class="inline-block">
                    <p class="font-arabic text-2xl sm:text-3xl lg:text-4xl text-primary-900 leading-relaxed font-semibold tracking-wide" dir="rtl">
                        {{ $settings['arabic_name'] ?? 'مَعْهَدُ يَنْبُوْعِ الْقُرْآنِ ١ بَاتِي' }}
                    </p>
                    <span class="inline-flex items-center gap-2 mt-2 px-3 py-1 rounded-md text-xs font-semibold tracking-wider uppercase text-primary-800 bg-primary-100/70 border border-primary-200/60">
                        Pondok Pesantren Tahfidzul Qur'an
                    </span>
                </div>

                {{-- Judul Utama --}}
                <h1 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl text-stone-900 leading-[1.18] tracking-tight">
                    {{ $settings['hero_title'] ?? "Pondok Pesantren Yanbu'ul Quran 1 Pati" }}
                </h1>

                {{-- Deskripsi Visi --}}
                <p class="text-base sm:text-lg text-stone-600 font-normal leading-relaxed max-w-xl">
                    {{ $settings['hero_subtitle'] ?? "Mencetak generasi penghafal Al-Qur'an 30 juz yang mutqin, menguasai ilmu syar'i salaf, serta berakhlak karimah." }}
                </p>

                {{-- Tombol Aksi Utama --}}
                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ url('/akademik/tahfidz') }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-lg text-sm font-semibold text-white bg-primary-700 hover:bg-primary-800 transition-colors shadow-sm">
                        {{ $settings['hero_cta_text'] ?? 'Lihat Program Tahfidz' }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                    <a href="{{ url('/kontak') }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-lg text-sm font-semibold text-stone-700 bg-white border border-stone-300 hover:bg-stone-50 transition-colors">
                        Informasi &amp; Kontak
                    </a>
                </div>

                {{-- Tiga Pilar Pondok (Pengganti Angka Duplikat) --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-6 border-t border-stone-200/80">
                    <div class="space-y-1">
                        <p class="text-xs font-bold uppercase tracking-wider text-primary-800">Talaqqi Bersanad</p>
                        <p class="text-xs text-stone-500">Mutqin 30 juz dengan bimbingan harian intensif.</p>
                    </div>
                    <div class="space-y-1 sm:border-l sm:border-stone-200/80 sm:pl-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-primary-800">Kitab Kuning</p>
                        <p class="text-xs text-stone-500">Kajian keilmuan syar'i bermadzhab Ahlussunnah.</p>
                    </div>
                    <div class="space-y-1 sm:border-l sm:border-stone-200/80 sm:pl-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-primary-800">Formal Kemenag</p>
                        <p class="text-xs text-stone-500">Kurikulum terpadu berijazah resmi nasional.</p>
                    </div>
                </div>

            </div>

            {{-- Kolom Kanan: Foto Lingkungan Pesantren yang Tajam & Proporsional --}}
            <div class="lg:col-span-5">
                <div class="relative rounded-2xl overflow-hidden border border-stone-200/90 shadow-md bg-stone-100 aspect-[4/3] lg:aspect-[4/5]">
                    <img src="{{ asset('images/masjid-alwaq.jpg') }}"
                         alt="Masjid dan Kompleks Yanbu'ul Quran 1 Pati"
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-stone-900/60 via-transparent to-transparent pointer-events-none"></div>
                    <div class="absolute bottom-4 left-4 right-4 text-white">
                        <p class="text-xs uppercase tracking-wider font-semibold text-stone-200">Kompleks Ma'had</p>
                        <p class="text-sm font-medium text-white">Lingkungan Asri &amp; Khidmat untuk Menghafal Al-Qur'an</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ============================================================
     2. FEATURE CARDS — 3 Pilar Pendidikan Ma'had
     ============================================================ --}}
<section class="py-16 lg:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
                $features = [
                    ['icon' => 'book',    'title' => "Tahfidzul Qur'an 30 Juz",   'desc' => "Bimbingan talaqqi bersanad dengan metode sabaq harian & muraja'ah terstruktur hingga mutqin.",  'href' => '/akademik/tahfidz'],
                    ['icon' => 'scroll',  'title' => 'Kajian Kitab Salaf',         'desc' => "Pendalaman ilmu syar'i: fiqih, nahwu, sharaf, tafsir, dan tauhid ala manhaj Ahlussunnah.",      'href' => '/akademik/kurikulum'],
                    ['icon' => 'shield',  'title' => 'Adab & Akhlak Santri',       'desc' => 'Pendidikan asrama 24 jam membentuk santri yang tawadhu, mandiri, dan berjiwa khidmah.',         'href' => '/profil/visi-misi'],
                ];
            @endphp

            @foreach($features as $f)
            <div class="group bg-[#FAF9F5] rounded-xl border border-stone-200/90 p-8 hover:border-primary-600/50 hover:bg-white transition-all shadow-none">
                <div class="w-11 h-11 rounded-lg mb-5 flex items-center justify-center bg-primary-100/80 text-primary-900 border border-primary-200/60">
                    @if($f['icon'] === 'book')
                    <svg class="w-5 h-5 text-primary-800" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    @elseif($f['icon'] === 'scroll')
                    <svg class="w-5 h-5 text-primary-800" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    @else
                    <svg class="w-5 h-5 text-primary-800" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    @endif
                </div>
                <h3 class="font-heading font-bold text-lg text-stone-900 mb-2 group-hover:text-primary-800 transition-colors">{{ $f['title'] }}</h3>
                <p class="text-sm text-stone-600 leading-relaxed mb-6">{{ $f['desc'] }}</p>
                <a href="{{ url($f['href']) }}" class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-primary-800 hover:text-primary-900 transition-colors">
                    Pelajari Program
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     3. ABOUT / SAMBUTAN — Dignified & Authentic Pesantren
     ============================================================ --}}
<section class="py-20 lg:py-28 bg-[#FAF8F5] border-t border-b border-stone-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">

            {{-- Sisi Kiri: Foto Khidmah / Masyayikh (Tanpa Floating Stars & Blobs) --}}
            <div class="lg:col-span-5">
                <div class="relative rounded-2xl overflow-hidden border border-stone-200 shadow-sm bg-white aspect-[4/5] max-w-md mx-auto lg:max-w-none">
                    <img src="https://images.unsplash.com/photo-1585036156171-384164a8c675?w=800&auto=format&fit=crop&q=80"
                         alt="Khidmah Al-Qur'an Yanbu'ul Quran" loading="lazy" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-stone-900/75 via-stone-900/20 to-transparent pointer-events-none"></div>
                    <div class="absolute bottom-5 left-5 right-5 text-white">
                        <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-semibold tracking-wider uppercase bg-primary-700/90 text-white mb-1.5">
                            Khidmah &amp; Sanad
                        </span>
                        <p class="font-heading font-bold text-base text-white">Bimbingan Masyayikh &amp; Dewan Asatidz</p>
                        <p class="text-xs text-stone-200 mt-0.5">Menjaga kemurnian bacaan, adab santri, dan sanad Al-Qur'an.</p>
                    </div>
                </div>
            </div>

            {{-- Sisi Kanan: Isi Sambutan --}}
            <div class="lg:col-span-7 space-y-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-primary-800">Sambutan Pengasuh</span>
                    <h2 class="font-heading font-bold text-3xl sm:text-4xl text-stone-900 leading-tight mt-1">
                        Mendidik Generasi Hafizh yang Mengamalkan Ilmu &amp; Menjaga Adab
                    </h2>
                </div>

                @if($sambutan?->content)
                <div class="text-stone-600 text-base leading-relaxed space-y-3">
                    {!! $sambutan->content !!}
                </div>
                @else
                <p class="text-stone-600 text-base leading-relaxed">
                    Alhamdulillah, Pondok Pesantren Yanbu'ul Quran 1 Pati hadir sebagai wujud khidmah dalam membina generasi penghafal Al-Qur'an yang mutqin, menguasai ilmu syar'i salaf, dan memiliki kepribadian tawadhu serta beradab mulia.
                </p>
                @endif

                {{-- Checklist Nilai Utama --}}
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                    @foreach([
                        "Bimbingan Talaqqi Bersanad",
                        "Kajian Kitab Kuning Salaf",
                        "Asrama Asri & Beradab",
                        "Ijazah Resmi Kemenag RI"
                    ] as $item)
                    <li class="flex items-center gap-2.5 text-sm font-medium text-stone-800">
                        <span class="w-5 h-5 rounded-full bg-primary-100 text-primary-800 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </span>
                        {{ $item }}
                    </li>
                    @endforeach
                </ul>

                <div class="pt-2">
                    <a href="{{ url('/profil/sejarah') }}"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-lg text-sm font-semibold text-primary-800 bg-white border border-stone-300 hover:bg-stone-50 transition-colors shadow-sm">
                        Baca Selengkapnya Profil &amp; Sejarah
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     4. STATS — Authentic Metric Ribbon: Khidmah dalam Angka
     ============================================================ --}}
<section class="py-14 bg-primary-900 border-y border-primary-950 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <span class="text-xs font-bold uppercase tracking-widest text-secondary-400">Khidmah &amp; Amanah Umat</span>
            <h2 class="font-heading font-bold text-2xl sm:text-3xl text-white mt-1">
                Pondok Pesantren Yanbu'ul Quran 1 dalam Angka
            </h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 divide-y sm:divide-y-0 sm:divide-x divide-primary-800/80 text-center">
            @php
                $stats = [
                    ['value' => $settings['stat_students'] ?? '350+', 'label' => 'Santri Aktif Mukim'],
                    ['value' => $settings['stat_teachers'] ?? '45+',  'label' => 'Dewan Asatidz & Murobbi'],
                    ['value' => $settings['stat_programs'] ?? '12',   'label' => 'Program Pembinaan & Kitab'],
                    ['value' => $settings['stat_alumni']   ?? '1.200+','label' => 'Alumni di Seluruh Nusantara'],
                ];
            @endphp
            @foreach($stats as $s)
            <div class="pt-4 sm:pt-0 sm:px-4">
                <p class="font-heading font-extrabold text-3xl sm:text-4xl text-secondary-300">{{ $s['value'] }}</p>
                <p class="text-xs uppercase tracking-wider text-stone-300 mt-1.5 font-medium">{{ $s['label'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     5. PROGRAM UNGGULAN
     ============================================================ --}}
<section class="py-20 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 space-y-2">
            <span class="text-xs font-bold uppercase tracking-widest text-primary-800">Kurikulum &amp; Pendidikan</span>
            <h2 class="font-heading font-bold text-3xl sm:text-4xl text-stone-900">Program Unggulan Pesantren</h2>
            <p class="text-stone-600 text-base max-w-xl mx-auto">Fondasi pembinaan santri dalam menghafal Al-Qur'an, mendalami kitab salaf, dan adab kepesantrenan.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($featuredPrograms as $program)
                <x-program-card :program="$program" />
            @empty
                <p class="text-center text-stone-400 col-span-3 py-12">Belum ada program unggulan.</p>
            @endforelse
        </div>

        <div class="text-center mt-10">
            <a href="{{ url('/akademik/tahfidz') }}"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-lg text-sm font-semibold text-primary-900 bg-white border border-stone-300 hover:bg-stone-50 transition-colors shadow-sm">
                Lihat Semua Program Akademik
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ============================================================
     6. BERITA TERBARU
     ============================================================ --}}
<section class="py-20 lg:py-24 bg-[#FAF9F5] border-t border-stone-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
            <div class="space-y-1">
                <span class="text-xs font-bold uppercase tracking-widest text-primary-800">Warta Ma'had</span>
                <h2 class="font-heading font-bold text-3xl sm:text-4xl text-stone-900">Kabar &amp; Pengumuman</h2>
            </div>
            <a href="{{ url('/berita') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary-800 hover:text-primary-900 shrink-0">
                Lihat Semua Berita
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($latestPosts as $post)
                <x-post-card :post="$post" />
            @empty
                <p class="text-center text-stone-400 col-span-3 py-12">Belum ada berita terbaru.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- ============================================================
     7. CTA BANNER — Undangan Pendaftaran Santri Baru (PSB)
     ============================================================ --}}
<section class="py-16 lg:py-20 bg-stone-50 border-t border-stone-200/70">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-2xl bg-primary-900 border border-primary-800 px-8 py-14 lg:px-14 text-center shadow-sm">
            <div class="relative z-10 max-w-2xl mx-auto space-y-5">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-semibold uppercase tracking-wider bg-primary-800 text-secondary-300 border border-primary-700">
                    Penerimaan Santri Baru (PSB)
                </span>
                <h2 class="font-heading font-bold text-2xl sm:text-3xl lg:text-4xl text-white leading-tight">
                    Daftarkan Putra-Putri Anda Bersama Yanbu'ul Quran
                </h2>
                <p class="text-stone-300 text-sm sm:text-base leading-relaxed">
                    Konsultasikan informasi pendaftaran, kuota mukim asrama tahfidz, dan tes penjajakan santri langsung kepada sekretariat ma'had kami.
                </p>
                <div class="flex flex-wrap justify-center gap-3 pt-3">
                    <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281234567890' }}?text={{ urlencode($settings['whatsapp_default_message'] ?? "Assalamu'alaikum") }}"
                       target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-lg text-sm font-semibold text-primary-950 bg-secondary-400 hover:bg-secondary-300 shadow-sm transition-colors">
                        <svg class="w-4 h-4 text-primary-950" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        Hubungi Pengurus via WhatsApp
                    </a>
                    <a href="{{ url('/kontak') }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-lg text-sm font-semibold text-white border border-primary-700 hover:bg-primary-800 transition-colors">
                        Lihat Lokasi &amp; Kontak Resmi
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
