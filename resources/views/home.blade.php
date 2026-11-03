@extends('layouts.app')

<x-meta-tags 
    :title="$settings['school_name'] ?? 'Yanbu\'ul Quran 1 Pati'"
    :description="$settings['hero_subtitle'] ?? 'Pondok Pesantren Tahfidzul Quran Yanbu\'ul Quran 1 Pati Jawa Tengah'"
/>

@section('content')
    <!-- ============================================
         1. HERO SECTION (Eduker style with green theme)
         ============================================ -->
    <section class="relative bg-primary-950 text-white min-h-[580px] lg:min-h-[640px] flex items-center overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1591604129939-f1efa4d9f7fa?w=1920&auto=format&fit=crop&q=80" 
                 alt="Pondok Pesantren Yanbu'ul Quran 1 Pati" 
                 class="w-full h-full object-cover object-center filter brightness-[0.35]">
            <div class="absolute inset-0 bg-gradient-to-r from-primary-950 via-primary-950/80 to-primary-900/60"></div>
        </div>

        <!-- Decorative Pattern -->
        <div class="absolute inset-0 opacity-5 pointer-events-none bg-[radial-gradient(#D4A843_1px,transparent_1px)] [background-size:24px_24px]"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
            <div class="max-w-3xl space-y-6">
                <!-- Tag / Badge -->
                <div class="inline-flex items-center space-x-2 bg-primary-800/80 border border-primary-700/80 rounded-full px-4 py-1.5 backdrop-blur-sm">
                    <span class="w-2 h-2 rounded-full bg-secondary-400 animate-pulse"></span>
                    <span class="text-xs uppercase tracking-widest text-secondary-300 font-semibold">Pondok Pesantren Tahfidz</span>
                </div>

                <!-- Arabic Calligraphy Subtitle -->
                <p class="font-arabic text-2xl sm:text-3xl text-secondary-300/90 leading-relaxed" dir="rtl">
                    {{ $settings['arabic_name'] ?? 'مَعْهَدُ يَنْبُوْعِ الْقُرْآنِ ١ بَاتِي' }}
                </p>

                <!-- Headline -->
                <h1 class="font-heading font-extrabold text-3xl sm:text-5xl lg:text-6xl text-white leading-tight tracking-tight">
                    {{ $settings['hero_title'] ?? "Pondok Pesantren Yanbu'ul Quran 1 Pati" }}
                </h1>

                <!-- Subtitle -->
                <p class="text-base sm:text-lg text-gray-300 leading-relaxed max-w-2xl">
                    {{ $settings['hero_subtitle'] ?? "Mencetak generasi penghafal Al-Qur'an 30 juz yang mutqin, menguasai ilmu syar'i salaf, serta berakhlak mulia dan mandiri." }}
                </p>

                <!-- Actions -->
                <div class="flex flex-wrap items-center gap-4 pt-4">
                    <x-button href="{{ url('/akademik/tahfidz') }}" variant="primary" size="lg" class="shadow-xl bg-primary-600 hover:bg-primary-500">
                        <span>{{ $settings['hero_cta_text'] ?? 'Lihat Program Unggulan' }}</span>
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </x-button>

                    <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281234567890' }}?text={{ urlencode($settings['whatsapp_default_message'] ?? 'Halo Admin') }}" 
                       target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center font-semibold rounded-xl px-6 py-3.5 text-base text-white bg-white/10 hover:bg-white/20 border border-white/20 backdrop-blur-sm transition duration-200">
                        <svg class="w-5 h-5 mr-2 text-emerald-400" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        <span>Konsultasi PSB</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================
         2. OVERLAPPING FEATURE CARDS (Eduker style)
         ============================================ -->
    <section class="relative z-20 -mt-16 sm:-mt-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Card 1: Tahfidz -->
            <div class="bg-white rounded-2xl p-8 shadow-xl border border-gray-100 hover:border-primary-300 transition duration-300 flex flex-col justify-between group">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-primary-100 text-primary-700 flex items-center justify-center mb-6 group-hover:bg-primary-600 group-hover:text-white transition duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h3 class="font-heading font-bold text-xl text-gray-900 mb-2">Tahfidzul Qur'an 30 Juz</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-6">
                        Bimbingan intensif talaqqi bersanad, sabaq harian, dan muraja'ah terstruktur dengan target capaian mutqin.
                    </p>
                </div>
                <a href="{{ url('/akademik/tahfidz') }}" class="inline-flex items-center text-sm font-semibold text-primary-600 hover:text-primary-800 group-hover:translate-x-1 transition duration-200">
                    <span>Pelajari Program</span>
                    <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>

            <!-- Card 2: Kurikulum Salaf -->
            <div class="bg-white rounded-2xl p-8 shadow-xl border border-gray-100 hover:border-primary-300 transition duration-300 flex flex-col justify-between group">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-secondary-100 text-secondary-600 flex items-center justify-center mb-6 group-hover:bg-secondary-400 group-hover:text-gray-900 transition duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h3 class="font-heading font-bold text-xl text-gray-900 mb-2">Kajian Kitab Salaf (Turats)</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-6">
                        Pendalaman ilmu-ilmu syar'i: fiqih, nahwu shorof, tafsir, dan tauhid berlandaskan madzhab Ahlussunnah wal Jama'ah.
                    </p>
                </div>
                <a href="{{ url('/akademik/kurikulum') }}" class="inline-flex items-center text-sm font-semibold text-primary-600 hover:text-primary-800 group-hover:translate-x-1 transition duration-200">
                    <span>Pelajari Kurikulum</span>
                    <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>

            <!-- Card 3: Karakter & Adab -->
            <div class="bg-white rounded-2xl p-8 shadow-xl border border-gray-100 hover:border-primary-300 transition duration-300 flex flex-col justify-between group">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-6 group-hover:bg-emerald-600 group-hover:text-white transition duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="font-heading font-bold text-xl text-gray-900 mb-2">Adab & Kemandirian Santri</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-6">
                        Pendidikan asrama yang membentuk karakter tawadhu', disiplin ibadah, kepemimpinan, dan kecakapan hidup sehari-hari.
                    </p>
                </div>
                <a href="{{ url('/profil/visi-misi') }}" class="inline-flex items-center text-sm font-semibold text-primary-600 hover:text-primary-800 group-hover:translate-x-1 transition duration-200">
                    <span>Lihat Nilai Kami</span>
                    <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- ============================================
         3. ABOUT / SAMBUTAN PENGASUH (Eduker style 2-col)
         ============================================ -->
    <section class="py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                <!-- Left: Photo with Islamic Frame Decor -->
                <div class="lg:col-span-5 relative">
                    <div class="relative mx-auto max-w-md lg:max-w-none">
                        <!-- Background Decorative Shapes -->
                        <div class="absolute -top-4 -left-4 w-72 h-72 bg-primary-100 rounded-3xl -z-10 transform -rotate-3"></div>
                        <div class="absolute -bottom-4 -right-4 w-72 h-72 bg-secondary-100 rounded-3xl -z-10 transform rotate-3"></div>

                        <!-- Main Image -->
                        <div class="relative rounded-3xl overflow-hidden shadow-2xl aspect-[4/5] bg-primary-800">
                            <img src="https://images.unsplash.com/photo-1544717305-2782549b5136?w=800&auto=format&fit=crop&q=80" 
                                 alt="Pengasuh Pondok Pesantren" 
                                 loading="lazy"
                                 class="w-full h-full object-cover">
                            
                            <!-- Overlay Badge -->
                            <div class="absolute bottom-4 left-4 right-4 bg-white/95 backdrop-blur-md rounded-2xl p-4 shadow-lg border border-gray-100">
                                <p class="text-xs uppercase tracking-wider font-semibold text-secondary-600">Pengasuh Pondok</p>
                                <p class="font-heading font-bold text-gray-900 text-sm sm:text-base">K.H. Ahmad Mahrus, Lc., M.Pd.I.</p>
                                <p class="text-xs text-gray-500">Alumni Al-Azhar Kairo • Pemegang Sanad Tahfidz</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Text Content -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center space-x-2">
                        <span class="w-8 h-0.5 bg-primary-600"></span>
                        <span class="text-xs font-bold uppercase tracking-widest text-primary-700">Sambutan Pengasuh</span>
                    </div>

                    <h2 class="font-heading font-bold text-3xl sm:text-4xl text-gray-900 leading-tight">
                        Mendidik Generasi Hafizh Al-Qur'an yang Mengamalkan Ilmu & Menjaga Adab
                    </h2>

                    <p class="font-arabic text-xl text-primary-800 leading-relaxed" dir="rtl">
                        بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ
                    </p>

                    <div class="prose-content text-gray-600 text-sm sm:text-base leading-relaxed space-y-4">
                        <p>
                            Alhamdulillah, puji syukur ke hadirat Allah SWT. Pondok Pesantren Yanbu'ul Quran 1 Pati hadir sebagai wujud khidmah dalam membina tunas-tunas bangsa agar istiqamah bersama kalam Ilahi.
                        </p>
                        <p>
                            Kami meyakini bahwa menghafal Al-Qur'an bukan sekadar menghafal bait-bait ayat, namun menanamkan nur kebaikan, ketenangan jiwa, dan akhlakul karimah yang akan menjadi benteng moral santri di tengah derasnya arus zaman.
                        </p>
                    </div>

                    <!-- Value Points (Eduker checkmarks) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                        <div class="flex items-center space-x-2.5">
                            <span class="w-5 h-5 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            </span>
                            <span class="text-sm font-medium text-gray-700">Bimbingan Talaqqi Bersanad</span>
                        </div>
                        <div class="flex items-center space-x-2.5">
                            <span class="w-5 h-5 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            </span>
                            <span class="text-sm font-medium text-gray-700">Asrama Kondusif & Asri</span>
                        </div>
                        <div class="flex items-center space-x-2.5">
                            <span class="w-5 h-5 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            </span>
                            <span class="text-sm font-medium text-gray-700">Kajian Kitab Kuning Salaf</span>
                        </div>
                        <div class="flex items-center space-x-2.5">
                            <span class="w-5 h-5 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            </span>
                            <span class="text-sm font-medium text-gray-700">Ijazah Formal Kemenag</span>
                        </div>
                    </div>

                    <div class="pt-4">
                        <x-button href="{{ url('/profil/sejarah') }}" variant="primary">
                            <span>Baca Selengkapnya</span>
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </x-button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================
         4. STATS COUNTER SECTION (Eduker style 4-col)
         ============================================ -->
    <section class="bg-primary-50 py-16 border-y border-primary-100/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <!-- Stat 1 -->
                <div class="space-y-2">
                    <div class="w-12 h-12 mx-auto rounded-xl bg-white text-secondary-500 shadow-sm flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div class="font-heading font-extrabold text-3xl sm:text-4xl text-primary-800">
                        {{ $settings['stat_students'] ?? '350+' }}
                    </div>
                    <p class="text-xs sm:text-sm font-medium text-gray-600">Santri Aktif Mukim</p>
                </div>

                <!-- Stat 2 -->
                <div class="space-y-2">
                    <div class="w-12 h-12 mx-auto rounded-xl bg-white text-secondary-500 shadow-sm flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div class="font-heading font-extrabold text-3xl sm:text-4xl text-primary-800">
                        {{ $settings['stat_teachers'] ?? '45+' }}
                    </div>
                    <p class="text-xs sm:text-sm font-medium text-gray-600">Dewan Asatidz & Pembina</p>
                </div>

                <!-- Stat 3 -->
                <div class="space-y-2">
                    <div class="w-12 h-12 mx-auto rounded-xl bg-white text-secondary-500 shadow-sm flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <div class="font-heading font-extrabold text-3xl sm:text-4xl text-primary-800">
                        {{ $settings['stat_programs'] ?? '12' }}
                    </div>
                    <p class="text-xs sm:text-sm font-medium text-gray-600">Program Pembinaan</p>
                </div>

                <!-- Stat 4 -->
                <div class="space-y-2">
                    <div class="w-12 h-12 mx-auto rounded-xl bg-white text-secondary-500 shadow-sm flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                    </div>
                    <div class="font-heading font-extrabold text-3xl sm:text-4xl text-primary-800">
                        {{ $settings['stat_alumni'] ?? '1.200+' }}
                    </div>
                    <p class="text-xs sm:text-sm font-medium text-gray-600">Alumni Tersebar Nasional</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================
         5. PROGRAM UNGGULAN SECTION
         ============================================ -->
    <section class="py-20 lg:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-heading 
                subtitle="Kurikulum Terpadu"
                badge="Pendidikan Santri">
                Program Unggulan Pondok Pesantren
            </x-section-heading>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($featuredPrograms as $program)
                    <x-program-card :program="$program" />
                @empty
                    <p class="text-gray-500 text-center col-span-3 py-8">Belum ada program unggulan yang ditampilkan.</p>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <x-button href="{{ url('/akademik/tahfidz') }}" variant="outline">
                    <span>Lihat Seluruh Program Akademik</span>
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </x-button>
            </div>
        </div>
    </section>

    <!-- ============================================
         6. BERITA TERBARU SECTION
         ============================================ -->
    <section class="py-20 lg:py-28 bg-gray-50 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-12">
                <div>
                    <span class="text-xs font-bold text-secondary-500 uppercase tracking-widest block mb-2">Warta Pondok</span>
                    <h2 class="font-heading font-bold text-2xl sm:text-3xl lg:text-4xl text-gray-900 leading-tight">
                        Kabar & Pengumuman Terbaru
                    </h2>
                </div>
                <div class="mt-4 md:mt-0">
                    <a href="{{ url('/berita') }}" class="inline-flex items-center text-sm font-semibold text-primary-600 hover:text-primary-800">
                        <span>Lihat Semua Berita</span>
                        <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($latestPosts as $post)
                    <x-post-card :post="$post" />
                @empty
                    <p class="text-gray-500 text-center col-span-3 py-8">Belum ada berita terbaru.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ============================================
         7. CALL TO ACTION / REGISTRATION BANNER
         ============================================ -->
    <section class="relative bg-gradient-to-br from-primary-900 via-primary-800 to-primary-950 text-white py-16 lg:py-20 overflow-hidden">
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-secondary-400/10 blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-primary-600/20 blur-3xl"></div>

        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-semibold uppercase tracking-wider bg-secondary-400/20 text-secondary-300 border border-secondary-400/30">
                Penerimaan Santri Baru (PSB)
            </span>

            <h2 class="font-heading font-bold text-3xl sm:text-4xl lg:text-5xl text-white leading-tight">
                Mari Menjadi Bagian dari Keluarga Besar Penghafal Al-Qur'an
            </h2>

            <p class="text-gray-300 text-base sm:text-lg max-w-2xl mx-auto leading-relaxed">
                Daftarkan putra-putri Anda dan konsultasikan informasi pendaftaran, kuota asrama, serta tes penjajakan baca Al-Qur'an langsung kepada pengurus kami.
            </p>

            <div class="pt-4 flex flex-wrap justify-center gap-4">
                <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281234567890' }}?text={{ urlencode($settings['whatsapp_default_message'] ?? 'Assalamu\'alaikum') }}" 
                   target="_blank" rel="noopener"
                   class="inline-flex items-center px-6 py-3.5 rounded-xl font-semibold text-base text-gray-900 bg-secondary-400 hover:bg-secondary-300 shadow-xl transition transform active:scale-95">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    <span>Hubungi Pengurus via WhatsApp</span>
                </a>

                <x-button href="{{ url('/kontak') }}" variant="outline" size="lg" class="border-white/40 text-white hover:bg-white hover:text-primary-900">
                    <span>Lihat Denah & Lokasi Pondok</span>
                </x-button>
            </div>
        </div>
    </section>
@endsection
