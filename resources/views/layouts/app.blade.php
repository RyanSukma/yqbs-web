<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($settings['school_name'] ?? "Yanbu'ul Quran 1 Pati") . ' — ' . ($settings['school_tagline'] ?? "Pondok Pesantren Tahfidz Al-Qur'an"))</title>
    <meta name="description" content="@yield('meta_description', $settings['hero_subtitle'] ?? "Pondok Pesantren Tahfidzul Qur'an Yanbu'ul Quran 1 Pati Jawa Tengah")">
    @yield('meta')
    @yield('og')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    {{-- Organization JSON-LD --}}
    <x-json-ld type="Organization" />
</head>
<body class="flex flex-col min-h-full bg-white text-slate-800 font-sans antialiased">

    {{-- =====================================================
         NAVBAR
         ===================================================== --}}
    <nav
        x-data="{ open: false, scrolled: false }"
        @scroll.window="scrolled = window.scrollY > 10"
        :class="scrolled ? 'shadow-md shadow-slate-100' : 'shadow-none'"
        class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-100 transition-shadow duration-300"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[72px]">

                {{-- Brand --}}
                <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 rounded-xl bg-primary-600 flex items-center justify-center shadow-sm group-hover:bg-primary-700 transition-colors">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <span class="block text-[15px] font-heading font-bold text-slate-900">Yanbu'ul Quran 1</span>
                        <span class="block text-[10px] font-semibold text-primary-500 uppercase tracking-widest">Pati, Jawa Tengah</span>
                    </div>
                </a>

                {{-- Desktop Nav --}}
                <div class="hidden lg:flex items-center gap-1">
                    <a href="{{ url('/') }}"
                       class="px-3.5 py-2 rounded-lg text-[13.5px] font-medium transition-colors
                              {{ request()->is('/') ? 'text-primary-600 bg-primary-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                        Beranda
                    </a>

                    {{-- Profil dropdown --}}
                    <div class="relative" x-data="{ open: false }" @mouseenter="open=true" @mouseleave="open=false">
                        <button class="flex items-center gap-1 px-3.5 py-2 rounded-lg text-[13.5px] font-medium transition-colors
                                       {{ request()->is('profil*') ? 'text-primary-600 bg-primary-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Profil
                            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-end="opacity-0 translate-y-1"
                             class="absolute top-full left-0 mt-2 w-52 bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-100 py-2 z-50">
                            <a href="{{ url('/profil/sejarah') }}"      class="block px-4 py-2.5 text-sm text-slate-600 hover:text-primary-600 hover:bg-primary-50 transition-colors">Sejarah Pondok</a>
                            <a href="{{ url('/profil/visi-misi') }}"    class="block px-4 py-2.5 text-sm text-slate-600 hover:text-primary-600 hover:bg-primary-50 transition-colors">Visi &amp; Misi</a>
                            <a href="{{ url('/profil/kepengurusan') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:text-primary-600 hover:bg-primary-50 transition-colors">Struktur Pengurus</a>
                            <a href="{{ url('/profil/fasilitas') }}"    class="block px-4 py-2.5 text-sm text-slate-600 hover:text-primary-600 hover:bg-primary-50 transition-colors">Fasilitas Pondok</a>
                        </div>
                    </div>

                    {{-- Akademik dropdown --}}
                    <div class="relative" x-data="{ open: false }" @mouseenter="open=true" @mouseleave="open=false">
                        <button class="flex items-center gap-1 px-3.5 py-2 rounded-lg text-[13.5px] font-medium transition-colors
                                       {{ request()->is('akademik*') ? 'text-primary-600 bg-primary-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Akademik
                            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="open"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-end="opacity-0 translate-y-1"
                             class="absolute top-full left-0 mt-2 w-56 bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-100 py-2 z-50">
                            <a href="{{ url('/akademik/tahfidz') }}"         class="block px-4 py-2.5 text-sm text-slate-600 hover:text-primary-600 hover:bg-primary-50 transition-colors">Program Tahfidzul Qur'an</a>
                            <a href="{{ url('/akademik/kurikulum') }}"       class="block px-4 py-2.5 text-sm text-slate-600 hover:text-primary-600 hover:bg-primary-50 transition-colors">Kurikulum &amp; Kitab Salaf</a>
                            <a href="{{ url('/akademik/ekstrakurikuler') }}" class="block px-4 py-2.5 text-sm text-slate-600 hover:text-primary-600 hover:bg-primary-50 transition-colors">Kegiatan Ekstrakurikuler</a>
                        </div>
                    </div>

                    <a href="{{ url('/berita') }}"
                       class="px-3.5 py-2 rounded-lg text-[13.5px] font-medium transition-colors
                              {{ request()->is('berita*') ? 'text-primary-600 bg-primary-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                        Berita
                    </a>
                    <a href="{{ url('/galeri') }}"
                       class="px-3.5 py-2 rounded-lg text-[13.5px] font-medium transition-colors
                              {{ request()->is('galeri*') ? 'text-primary-600 bg-primary-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                        Galeri
                    </a>
                    <a href="{{ url('/kontak') }}"
                       class="px-3.5 py-2 rounded-lg text-[13.5px] font-medium transition-colors
                              {{ request()->is('kontak*') ? 'text-primary-600 bg-primary-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                        Kontak
                    </a>
                </div>

                {{-- CTA Button --}}
                <div class="hidden lg:flex items-center gap-3">
                    <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281234567890' }}?text={{ urlencode($settings['whatsapp_default_message'] ?? 'Halo Admin') }}"
                       target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 shadow-sm shadow-primary-200 transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                        </svg>
                        Hubungi Kami
                    </a>
                </div>

                {{-- Mobile hamburger --}}
                <button @click="open = !open"
                        class="lg:hidden p-2.5 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors focus:outline-none"
                        aria-label="Menu">
                    <svg x-show="!open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="open"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="lg:hidden border-t border-slate-100 bg-white px-4 pb-6 pt-3 space-y-1">

            <a href="{{ url('/') }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->is('/') ? 'text-primary-600 bg-primary-50' : 'text-slate-700 hover:bg-slate-50' }}">Beranda</a>

            <div x-data="{ sub: false }">
                <button @click="sub = !sub" class="w-full flex justify-between items-center px-3 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50">
                    <span>Profil</span>
                    <svg class="w-4 h-4 transition-transform" :class="sub && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="sub" class="pl-4 pt-1 space-y-1">
                    <a href="{{ url('/profil/sejarah') }}"      class="block px-3 py-2 text-sm text-slate-600 hover:text-primary-600 rounded-lg">Sejarah Pondok</a>
                    <a href="{{ url('/profil/visi-misi') }}"    class="block px-3 py-2 text-sm text-slate-600 hover:text-primary-600 rounded-lg">Visi &amp; Misi</a>
                    <a href="{{ url('/profil/kepengurusan') }}" class="block px-3 py-2 text-sm text-slate-600 hover:text-primary-600 rounded-lg">Struktur Pengurus</a>
                    <a href="{{ url('/profil/fasilitas') }}"    class="block px-3 py-2 text-sm text-slate-600 hover:text-primary-600 rounded-lg">Fasilitas Pondok</a>
                </div>
            </div>

            <div x-data="{ sub: false }">
                <button @click="sub = !sub" class="w-full flex justify-between items-center px-3 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50">
                    <span>Akademik</span>
                    <svg class="w-4 h-4 transition-transform" :class="sub && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="sub" class="pl-4 pt-1 space-y-1">
                    <a href="{{ url('/akademik/tahfidz') }}"         class="block px-3 py-2 text-sm text-slate-600 hover:text-primary-600 rounded-lg">Program Tahfidzul Qur'an</a>
                    <a href="{{ url('/akademik/kurikulum') }}"       class="block px-3 py-2 text-sm text-slate-600 hover:text-primary-600 rounded-lg">Kurikulum &amp; Kitab Salaf</a>
                    <a href="{{ url('/akademik/ekstrakurikuler') }}" class="block px-3 py-2 text-sm text-slate-600 hover:text-primary-600 rounded-lg">Kegiatan Ekstrakurikuler</a>
                </div>
            </div>

            <a href="{{ url('/berita') }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->is('berita*') ? 'text-primary-600 bg-primary-50' : 'text-slate-700 hover:bg-slate-50' }}">Berita</a>
            <a href="{{ url('/galeri') }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->is('galeri*') ? 'text-primary-600 bg-primary-50' : 'text-slate-700 hover:bg-slate-50' }}">Galeri</a>
            <a href="{{ url('/kontak') }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->is('kontak*') ? 'text-primary-600 bg-primary-50' : 'text-slate-700 hover:bg-slate-50' }}">Kontak</a>

            <div class="pt-3 border-t border-slate-100">
                <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281234567890' }}"
                   target="_blank" rel="noopener"
                   class="flex items-center justify-center gap-2 w-full px-4 py-3 rounded-xl text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- =====================================================
         FOOTER
         ===================================================== --}}
    <footer class="bg-slate-900 text-slate-400 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-slate-800">

                {{-- Identity --}}
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-primary-600 flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-white font-heading font-bold text-[15px]">Yanbu'ul Quran 1</p>
                            <p class="text-[10px] font-semibold text-primary-400 uppercase tracking-widest">Pati, Jawa Tengah</p>
                        </div>
                    </div>
                    <p class="font-arabic text-lg text-slate-300 leading-relaxed" dir="rtl">
                        {{ $settings['arabic_name'] ?? 'مَعْهَدُ يَنْبُوْعِ الْقُرْآنِ ١' }}
                    </p>
                    <p class="text-sm leading-relaxed">
                        {{ $settings['school_tagline'] ?? "Pondok Pesantren Tahfidzul Qur'an — membina generasi hafizh berakhlak mulia." }}
                    </p>
                    {{-- Socials --}}
                    <div class="flex gap-2 pt-1">
                        @if(!empty($settings['instagram']))
                        <a href="{{ $settings['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"
                           class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-primary-600 flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        @endif
                        @if(!empty($settings['youtube']))
                        <a href="{{ $settings['youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube"
                           class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-primary-600 flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4 text-slate-400" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                        @endif
                        @if(!empty($settings['facebook']))
                        <a href="{{ $settings['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"
                           class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-primary-600 flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4 text-slate-400" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        @endif
                    </div>
                </div>

                {{-- Nav links --}}
                <div>
                    <h4 class="text-white font-heading font-semibold text-sm mb-4">Navigasi</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ url('/') }}"                    class="hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="{{ url('/profil/sejarah') }}"      class="hover:text-white transition-colors">Sejarah Pondok</a></li>
                        <li><a href="{{ url('/profil/visi-misi') }}"    class="hover:text-white transition-colors">Visi &amp; Misi</a></li>
                        <li><a href="{{ url('/profil/kepengurusan') }}" class="hover:text-white transition-colors">Struktur Pengurus</a></li>
                        <li><a href="{{ url('/profil/fasilitas') }}"    class="hover:text-white transition-colors">Fasilitas</a></li>
                    </ul>
                </div>

                {{-- Programs --}}
                <div>
                    <h4 class="text-white font-heading font-semibold text-sm mb-4">Program</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ url('/akademik/tahfidz') }}"         class="hover:text-white transition-colors">Tahfidzul Qur'an</a></li>
                        <li><a href="{{ url('/akademik/kurikulum') }}"       class="hover:text-white transition-colors">Kajian Kitab Salaf</a></li>
                        <li><a href="{{ url('/akademik/ekstrakurikuler') }}" class="hover:text-white transition-colors">Ekstrakurikuler</a></li>
                        <li><a href="{{ url('/berita') }}"                   class="hover:text-white transition-colors">Berita &amp; Info</a></li>
                        <li><a href="{{ url('/galeri') }}"                   class="hover:text-white transition-colors">Galeri Foto</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h4 class="text-white font-heading font-semibold text-sm mb-4">Kontak</h4>
                    <ul class="space-y-3 text-sm">
                        <li class="flex gap-2.5">
                            <svg class="w-4 h-4 text-primary-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>{{ $settings['address'] ?? 'Pati, Jawa Tengah' }}</span>
                        </li>
                        <li class="flex gap-2.5">
                            <svg class="w-4 h-4 text-primary-400 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                            <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281234567890' }}" target="_blank" rel="noopener" class="hover:text-white transition-colors">
                                +{{ $settings['whatsapp_number'] ?? '62 812-3456-7890' }}
                            </a>
                        </li>
                        <li class="flex gap-2.5">
                            <svg class="w-4 h-4 text-primary-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:{{ $settings['email'] ?? 'info@yqbs.sch.id' }}" class="hover:text-white transition-colors">
                                {{ $settings['email'] ?? 'info@yqbs.sch.id' }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} {{ $settings['school_name'] ?? "Yanbu'ul Quran 1 Pati" }}. Seluruh hak cipta dilindungi.</p>
                <div class="flex gap-4">
                    <a href="{{ url('/sitemap.xml') }}" class="hover:text-slate-300 transition-colors">Sitemap</a>
                    <a href="{{ url('/kontak') }}"      class="hover:text-slate-300 transition-colors">Kontak</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- WhatsApp FAB --}}
    <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281234567890' }}?text={{ urlencode($settings['whatsapp_default_message'] ?? "Assalamu'alaikum") }}"
       target="_blank" rel="noopener"
       aria-label="Chat WhatsApp"
       class="fixed bottom-6 right-6 z-50 w-13 h-13 flex items-center justify-center w-14 h-14 bg-emerald-500 hover:bg-emerald-600 text-white rounded-full shadow-2xl shadow-emerald-300/40 transition-all hover:scale-110 active:scale-95 focus:outline-none focus:ring-4 focus:ring-emerald-300">
        <span class="absolute inset-0 rounded-full bg-emerald-400 animate-ping opacity-50"></span>
        <svg class="w-7 h-7 relative" fill="currentColor" viewBox="0 0 24 24">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
        </svg>
    </a>

    @stack('scripts')
</body>
</html>
