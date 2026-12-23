<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($settings['school_name'] ?? "Yanbu'ul Quran 1 Pati") . ' | ' . ($settings['school_tagline'] ?? "Pondok Pesantren Tahfidz Al-Qur'an"))</title>
    <meta name="description" content="@yield('meta_description', $settings['hero_subtitle'] ?? "Pondok Pesantren Tahfidzul Qur'an Yanbu'ul Quran 1 Pati Jawa Tengah")">
    @yield('meta')
    @yield('og')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Geist:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Geist:wght@400;500;600;700&display=swap" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Geist:wght@400;500;600;700&display=swap">
    </noscript>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <x-json-ld type="Organization" />
</head>
<body class="flex flex-col min-h-full bg-white text-stone-900 font-sans antialiased">

    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:px-4 focus:py-2.5 focus:rounded-lg focus:bg-primary-900 focus:text-white focus:text-sm focus:font-semibold">
        Lewati ke konten utama
    </a>

    @php
        $waNumber = $settings['whatsapp_number'] ?? '6281234567890';
        $isExampleWa = $waNumber === '6281234567890';
        $waDefaultMessage = $settings['whatsapp_default_message'] ?? "Assalamu'alaikum, saya ingin berkonsultasi mengenai informasi pondok.";
        $waHref = 'https://wa.me/' . $waNumber . '?text=' . urlencode($waDefaultMessage);
    @endphp

    <header
        x-data="{ open: false, scrolled: false }"
        @scroll.window="scrolled = window.scrollY > 10"
        @keydown.escape.window="open = false"
        :class="scrolled ? 'border-stone-300' : 'border-stone-200'"
        class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b transition-colors duration-200"
    >
        <nav aria-label="Navigasi utama" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[72px] gap-4">

                <a href="{{ url('/') }}" class="flex items-center gap-3 min-h-11 rounded-lg pr-1">
                    <span aria-hidden="true"
                          class="w-10 h-10 rounded-lg bg-primary-800 text-secondary-300 border border-primary-900 flex items-center justify-center font-heading font-bold text-sm tracking-tight shrink-0">
                        YQ
                    </span>
                    <span class="leading-tight">
                        <span class="block text-[15px] font-heading font-semibold text-stone-900">Yanbu'ul Quran 1</span>
                        <span class="block text-xs font-medium text-primary-700">Pati, Jawa Tengah</span>
                    </span>
                </a>

                <div class="hidden lg:flex items-center gap-1">
                    <a href="{{ url('/') }}"
                       class="min-h-11 px-3.5 inline-flex items-center rounded-lg text-sm font-medium transition-colors
                              {{ request()->is('/') ? 'text-primary-800 bg-primary-50' : 'text-stone-700 hover:text-stone-900 hover:bg-stone-100' }}">
                        Beranda
                    </a>

                    <div class="relative"
                         x-data="{ open: false }"
                         @mouseenter="if (window.matchMedia('(hover: hover)').matches) open = true"
                         @mouseleave="if (window.matchMedia('(hover: hover)').matches) open = false"
                         @click.outside="open = false"
                         @keydown.escape.window="open = false">
                        <button type="button"
                                @click="open = !open"
                                :aria-expanded="open.toString()"
                                aria-haspopup="true"
                                aria-controls="desktop-profil-menu"
                                class="min-h-11 px-3.5 inline-flex items-center gap-1.5 rounded-lg text-sm font-medium transition-colors
                                       {{ request()->is('profil*') ? 'text-primary-800 bg-primary-50' : 'text-stone-700 hover:text-stone-900 hover:bg-stone-100' }}">
                            Profil
                            <svg aria-hidden="true" class="w-4 h-4 transition-transform duration-150" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div id="desktop-profil-menu"
                             x-cloak
                             x-show="open"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-end="opacity-0 translate-y-1"
                             class="absolute top-full left-0 mt-1.5 w-56 bg-white rounded-lg shadow-lg border border-stone-200 py-1.5 z-50">
                            <a href="{{ url('/profil/sejarah') }}" class="min-h-11 px-4 flex items-center text-sm text-stone-700 hover:text-primary-800 hover:bg-primary-50 transition-colors">Sejarah Pondok</a>
                            <a href="{{ url('/profil/visi-misi') }}" class="min-h-11 px-4 flex items-center text-sm text-stone-700 hover:text-primary-800 hover:bg-primary-50 transition-colors">Visi &amp; Misi</a>
                            <a href="{{ url('/profil/kepengurusan') }}" class="min-h-11 px-4 flex items-center text-sm text-stone-700 hover:text-primary-800 hover:bg-primary-50 transition-colors">Struktur Pengurus</a>
                            <a href="{{ url('/profil/fasilitas') }}" class="min-h-11 px-4 flex items-center text-sm text-stone-700 hover:text-primary-800 hover:bg-primary-50 transition-colors">Fasilitas Pondok</a>
                        </div>
                    </div>

                    <div class="relative"
                         x-data="{ open: false }"
                         @mouseenter="if (window.matchMedia('(hover: hover)').matches) open = true"
                         @mouseleave="if (window.matchMedia('(hover: hover)').matches) open = false"
                         @click.outside="open = false"
                         @keydown.escape.window="open = false">
                        <button type="button"
                                @click="open = !open"
                                :aria-expanded="open.toString()"
                                aria-haspopup="true"
                                aria-controls="desktop-akademik-menu"
                                class="min-h-11 px-3.5 inline-flex items-center gap-1.5 rounded-lg text-sm font-medium transition-colors
                                       {{ request()->is('akademik*') ? 'text-primary-800 bg-primary-50' : 'text-stone-700 hover:text-stone-900 hover:bg-stone-100' }}">
                            Akademik
                            <svg aria-hidden="true" class="w-4 h-4 transition-transform duration-150" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div id="desktop-akademik-menu"
                             x-cloak
                             x-show="open"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-end="opacity-0 translate-y-1"
                             class="absolute top-full left-0 mt-1.5 w-60 bg-white rounded-lg shadow-lg border border-stone-200 py-1.5 z-50">
                            <a href="{{ url('/akademik/tahfidz') }}" class="min-h-11 px-4 flex items-center text-sm text-stone-700 hover:text-primary-800 hover:bg-primary-50 transition-colors">Program Tahfidzul Qur'an</a>
                            <a href="{{ url('/akademik/kurikulum') }}" class="min-h-11 px-4 flex items-center text-sm text-stone-700 hover:text-primary-800 hover:bg-primary-50 transition-colors">Kurikulum &amp; Kitab Salaf</a>
                            <a href="{{ url('/akademik/ekstrakurikuler') }}" class="min-h-11 px-4 flex items-center text-sm text-stone-700 hover:text-primary-800 hover:bg-primary-50 transition-colors">Kegiatan Ekstrakurikuler</a>
                        </div>
                    </div>

                    <a href="{{ url('/berita') }}"
                       class="min-h-11 px-3.5 inline-flex items-center rounded-lg text-sm font-medium transition-colors
                              {{ request()->is('berita*') ? 'text-primary-800 bg-primary-50' : 'text-stone-700 hover:text-stone-900 hover:bg-stone-100' }}">
                        Berita
                    </a>
                    <a href="{{ url('/galeri') }}"
                       class="min-h-11 px-3.5 inline-flex items-center rounded-lg text-sm font-medium transition-colors
                              {{ request()->is('galeri*') ? 'text-primary-800 bg-primary-50' : 'text-stone-700 hover:text-stone-900 hover:bg-stone-100' }}">
                        Galeri
                    </a>
                    <a href="{{ url('/kontak') }}"
                       class="min-h-11 px-3.5 inline-flex items-center rounded-lg text-sm font-medium transition-colors
                              {{ request()->is('kontak*') ? 'text-primary-800 bg-primary-50' : 'text-stone-700 hover:text-stone-900 hover:bg-stone-100' }}">
                        Kontak
                    </a>
                </div>

                <div class="hidden lg:flex items-center">
                    <a href="{{ $waHref }}"
                       target="_blank" rel="noopener"
                       class="min-h-11 px-4 inline-flex items-center gap-2 rounded-lg text-sm font-semibold text-white bg-primary-700 hover:bg-primary-800 active:bg-primary-900 transition-colors">
                        Hubungi Sekretariat
                    </a>
                </div>

                <button type="button"
                        @click="open = !open"
                        :aria-expanded="open.toString()"
                        aria-controls="mobile-nav"
                        class="lg:hidden min-h-11 px-3 rounded-lg border border-stone-300 text-stone-800 hover:bg-stone-100 active:bg-stone-200 inline-flex items-center gap-2 transition-colors">
                    <svg aria-hidden="true" x-show="!open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg aria-hidden="true" x-cloak x-show="open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    <span class="text-sm font-medium" x-text="open ? 'Tutup' : 'Menu'">Menu</span>
                </button>
            </div>
        </nav>

        <div id="mobile-nav"
             x-cloak
             x-show="open"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-end="opacity-0 -translate-y-1"
             class="lg:hidden border-t border-stone-200 bg-white px-4 pb-5 pt-3 space-y-1 max-h-[calc(100dvh-72px)] overflow-y-auto">

            <a href="{{ url('/') }}"
               class="min-h-11 px-3 flex items-center rounded-lg text-sm font-medium {{ request()->is('/') ? 'text-primary-800 bg-primary-50' : 'text-stone-800 hover:bg-stone-100' }}">
                Beranda
            </a>

            <div x-data="{ sub: {{ request()->is('profil*') ? 'true' : 'false' }} }">
                <button type="button"
                        @click="sub = !sub"
                        :aria-expanded="sub.toString()"
                        aria-controls="mobile-profil-menu"
                        class="w-full min-h-11 px-3 flex justify-between items-center rounded-lg text-sm font-medium text-stone-800 hover:bg-stone-100">
                    <span>Profil</span>
                    <svg aria-hidden="true" class="w-4 h-4 transition-transform duration-150" :class="sub && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div id="mobile-profil-menu" x-cloak x-show="sub" class="pl-4 pt-1 space-y-1">
                    <a href="{{ url('/profil/sejarah') }}" class="min-h-11 px-3 flex items-center text-sm text-stone-700 hover:text-primary-800 hover:bg-primary-50 rounded-lg">Sejarah Pondok</a>
                    <a href="{{ url('/profil/visi-misi') }}" class="min-h-11 px-3 flex items-center text-sm text-stone-700 hover:text-primary-800 hover:bg-primary-50 rounded-lg">Visi &amp; Misi</a>
                    <a href="{{ url('/profil/kepengurusan') }}" class="min-h-11 px-3 flex items-center text-sm text-stone-700 hover:text-primary-800 hover:bg-primary-50 rounded-lg">Struktur Pengurus</a>
                    <a href="{{ url('/profil/fasilitas') }}" class="min-h-11 px-3 flex items-center text-sm text-stone-700 hover:text-primary-800 hover:bg-primary-50 rounded-lg">Fasilitas Pondok</a>
                </div>
            </div>

            <div x-data="{ sub: {{ request()->is('akademik*') ? 'true' : 'false' }} }">
                <button type="button"
                        @click="sub = !sub"
                        :aria-expanded="sub.toString()"
                        aria-controls="mobile-akademik-menu"
                        class="w-full min-h-11 px-3 flex justify-between items-center rounded-lg text-sm font-medium text-stone-800 hover:bg-stone-100">
                    <span>Akademik</span>
                    <svg aria-hidden="true" class="w-4 h-4 transition-transform duration-150" :class="sub && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div id="mobile-akademik-menu" x-cloak x-show="sub" class="pl-4 pt-1 space-y-1">
                    <a href="{{ url('/akademik/tahfidz') }}" class="min-h-11 px-3 flex items-center text-sm text-stone-700 hover:text-primary-800 hover:bg-primary-50 rounded-lg">Program Tahfidzul Qur'an</a>
                    <a href="{{ url('/akademik/kurikulum') }}" class="min-h-11 px-3 flex items-center text-sm text-stone-700 hover:text-primary-800 hover:bg-primary-50 rounded-lg">Kurikulum &amp; Kitab Salaf</a>
                    <a href="{{ url('/akademik/ekstrakurikuler') }}" class="min-h-11 px-3 flex items-center text-sm text-stone-700 hover:text-primary-800 hover:bg-primary-50 rounded-lg">Kegiatan Ekstrakurikuler</a>
                </div>
            </div>

            <a href="{{ url('/berita') }}" class="min-h-11 px-3 flex items-center rounded-lg text-sm font-medium {{ request()->is('berita*') ? 'text-primary-800 bg-primary-50' : 'text-stone-800 hover:bg-stone-100' }}">Berita</a>
            <a href="{{ url('/galeri') }}" class="min-h-11 px-3 flex items-center rounded-lg text-sm font-medium {{ request()->is('galeri*') ? 'text-primary-800 bg-primary-50' : 'text-stone-800 hover:bg-stone-100' }}">Galeri</a>
            <a href="{{ url('/kontak') }}" class="min-h-11 px-3 flex items-center rounded-lg text-sm font-medium {{ request()->is('kontak*') ? 'text-primary-800 bg-primary-50' : 'text-stone-800 hover:bg-stone-100' }}">Kontak</a>

            <div class="pt-3 border-t border-stone-200">
                <a href="{{ $waHref }}"
                   target="_blank" rel="noopener"
                   class="min-h-11 flex items-center justify-center w-full px-4 rounded-lg text-sm font-semibold text-white bg-primary-700 hover:bg-primary-800 transition-colors">
                    Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <footer class="surface-dark bg-primary-950 text-stone-300 border-t border-primary-900 pt-14 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-primary-900">

                <div class="lg:col-span-4 space-y-4">
                    <div class="flex items-center gap-3">
                        <span aria-hidden="true"
                              class="w-10 h-10 rounded-lg bg-primary-900 text-secondary-300 border border-primary-800 flex items-center justify-center font-heading font-bold text-sm tracking-tight shrink-0">
                            YQ
                        </span>
                        <div>
                            <p class="text-white font-heading font-semibold text-[15px]">Yanbu'ul Quran 1</p>
                            <p class="text-xs font-medium text-primary-300">Pati, Jawa Tengah</p>
                        </div>
                    </div>
                    <p class="font-arabic text-xl text-stone-200 leading-relaxed" dir="rtl">
                        {{ $settings['arabic_name'] ?? 'مَعْهَدُ يَنْبُوْعِ الْقُرْآنِ ١' }}
                    </p>
                    <p class="text-sm leading-relaxed text-stone-300 max-w-sm">
                        {{ $settings['school_tagline'] ?? "Pondok Pesantren Tahfidzul Qur'an: membina generasi hafizh berakhlak mulia." }}
                    </p>
                    @if(!empty($settings['instagram']) || !empty($settings['youtube']) || !empty($settings['facebook']))
                        <div class="flex gap-2.5 pt-1">
                            @if(!empty($settings['instagram']))
                            <a href="{{ $settings['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"
                               class="w-11 h-11 rounded-lg bg-primary-900 hover:bg-primary-800 border border-primary-800 text-stone-200 flex items-center justify-center transition-colors">
                                <svg aria-hidden="true" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                            @endif
                            @if(!empty($settings['youtube']))
                            <a href="{{ $settings['youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube"
                               class="w-11 h-11 rounded-lg bg-primary-900 hover:bg-primary-800 border border-primary-800 text-stone-200 flex items-center justify-center transition-colors">
                                <svg aria-hidden="true" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            </a>
                            @endif
                            @if(!empty($settings['facebook']))
                            <a href="{{ $settings['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"
                               class="w-11 h-11 rounded-lg bg-primary-900 hover:bg-primary-800 border border-primary-800 text-stone-200 flex items-center justify-center transition-colors">
                                <svg aria-hidden="true" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-2">
                    <h2 class="text-white font-heading font-semibold text-sm mb-3">Profil</h2>
                    <ul class="space-y-1 text-sm">
                        <li><a href="{{ url('/profil/sejarah') }}" class="min-h-10 inline-flex items-center hover:text-white transition-colors">Sejarah Pondok</a></li>
                        <li><a href="{{ url('/profil/visi-misi') }}" class="min-h-10 inline-flex items-center hover:text-white transition-colors">Visi &amp; Misi</a></li>
                        <li><a href="{{ url('/profil/kepengurusan') }}" class="min-h-10 inline-flex items-center hover:text-white transition-colors">Struktur Pengurus</a></li>
                        <li><a href="{{ url('/profil/fasilitas') }}" class="min-h-10 inline-flex items-center hover:text-white transition-colors">Fasilitas Pondok</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-2">
                    <h2 class="text-white font-heading font-semibold text-sm mb-3">Akademik &amp; Info</h2>
                    <ul class="space-y-1 text-sm">
                        <li><a href="{{ url('/akademik/tahfidz') }}" class="min-h-10 inline-flex items-center hover:text-white transition-colors">Tahfidzul Qur'an</a></li>
                        <li><a href="{{ url('/akademik/kurikulum') }}" class="min-h-10 inline-flex items-center hover:text-white transition-colors">Kajian Kitab Salaf</a></li>
                        <li><a href="{{ url('/akademik/ekstrakurikuler') }}" class="min-h-10 inline-flex items-center hover:text-white transition-colors">Ekstrakurikuler</a></li>
                        <li><a href="{{ url('/berita') }}" class="min-h-10 inline-flex items-center hover:text-white transition-colors">Berita &amp; Pengumuman</a></li>
                        <li><a href="{{ url('/galeri') }}" class="min-h-10 inline-flex items-center hover:text-white transition-colors">Galeri Dokumentasi</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-4">
                    <h2 class="text-white font-heading font-semibold text-sm mb-3">Sekretariat &amp; Kontak</h2>
                    <ul class="space-y-3 text-sm text-stone-300">
                        <li class="flex gap-2.5">
                            <svg aria-hidden="true" class="w-4 h-4 text-secondary-300 shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>{{ $settings['address'] ?? 'Pati, Jawa Tengah' }}</span>
                        </li>
                        <li class="flex gap-2.5 items-start">
                            <svg aria-hidden="true" class="w-4 h-4 text-secondary-300 shrink-0 mt-1" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                            <span class="flex flex-wrap items-center gap-1.5">
                                <a href="{{ $waHref }}" target="_blank" rel="noopener" class="hover:text-white underline underline-offset-2 transition-colors">
                                    +{{ $waNumber }}
                                </a>
                                @if($isExampleWa)
                                    <span class="inline-block px-1.5 py-0.5 rounded text-[11px] font-medium bg-primary-900 text-secondary-300 border border-primary-800">[Contoh Nomor WA]</span>
                                @endif
                            </span>
                        </li>
                        <li class="flex gap-2.5">
                            <svg aria-hidden="true" class="w-4 h-4 text-secondary-300 shrink-0 mt-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:{{ $settings['email'] ?? 'info@yqbs.sch.id' }}" class="hover:text-white underline underline-offset-2 transition-colors">
                                {{ $settings['email'] ?? 'info@yqbs.sch.id' }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-stone-300">
                <p>&copy; {{ date('Y') }} {{ $settings['school_name'] ?? "Yanbu'ul Quran 1 Pati" }}. Hak cipta dilindungi.</p>
                <div class="flex gap-6">
                    <a href="{{ url('/sitemap.xml') }}" class="min-h-10 inline-flex items-center hover:text-white transition-colors">Sitemap</a>
                    <a href="{{ url('/kontak') }}" class="min-h-10 inline-flex items-center hover:text-white transition-colors">Kontak Resmi</a>
                </div>
            </div>
        </div>
    </footer>

    <a href="{{ $waHref }}"
       target="_blank" rel="noopener"
       aria-label="Chat pengurus pondok via WhatsApp"
       class="fixed bottom-5 right-5 z-40 min-w-12 min-h-12 px-4 py-3 bg-primary-700 hover:bg-primary-800 active:bg-primary-900 text-white rounded-lg border border-primary-800 shadow-lg inline-flex items-center gap-2 transition-colors">
        <svg aria-hidden="true" class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
        </svg>
        <span class="hidden sm:inline text-sm font-semibold">Chat Pengurus</span>
    </a>

    @stack('scripts')
</body>
</html>
