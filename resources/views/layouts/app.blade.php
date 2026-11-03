<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <title>@yield('title', ($settings['school_name'] ?? "Yanbu'ul Quran 1 Pati") . ' — ' . ($settings['school_tagline'] ?? "Pondok Pesantren Tahfidz Al-Qur'an"))</title>
    
    <meta name="description" content="@yield('meta_description', $settings['hero_subtitle'] ?? 'Pondok Pesantren Tahfidzul Quran Yanbu\'ul Quran 1 Pati Jawa Tengah')">
    @yield('meta')
    @yield('og')

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="flex flex-col min-h-full bg-gray-50 text-gray-800 font-sans antialiased selection:bg-primary-500 selection:text-white">

    <!-- Top Info Bar (Hidden on Mobile) -->
    <header class="bg-primary-900 text-gray-200 text-xs py-2 px-4 border-b border-primary-800 hidden md:block">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-6">
                <span class="inline-flex items-center space-x-2">
                    <svg class="w-3.5 h-3.5 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span>{{ $settings['address'] ?? 'Pati, Jawa Tengah' }}</span>
                </span>
                <span class="inline-flex items-center space-x-2">
                    <svg class="w-3.5 h-3.5 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <span>{{ $settings['email'] ?? 'info@yqbs.sch.id' }}</span>
                </span>
            </div>
            <div class="flex items-center space-x-4">
                <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281234567890' }}" target="_blank" rel="noopener" class="inline-flex items-center space-x-1.5 text-secondary-300 hover:text-white transition">
                    <svg class="w-3.5 h-3.5 text-emerald-400" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    <span>+{{ $settings['whatsapp_number'] ?? '62 812-3456-7890' }}</span>
                </a>
                <span class="text-primary-600">|</span>
                <span class="font-arabic text-sm text-secondary-300">{{ $settings['arabic_name'] ?? 'مَعْهَدُ يَنْبُوْعِ الْقُرْآنِ' }}</span>
            </div>
        </div>
    </header>

    <!-- Main Navigation Bar -->
    <nav x-data="{ mobileMenu: false, scrolled: false, profilOpen: false, akademikOpen: false }"
         @scroll.window="scrolled = (window.pageYOffset > 20)"
         :class="{ 'shadow-md': scrolled, 'bg-white/95 backdrop-blur-md': true }"
         class="sticky top-0 z-40 bg-white border-b border-gray-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <!-- Brand / Logo Area -->
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center space-x-3 group">
                        <div class="w-11 h-11 rounded-xl bg-primary-600 flex items-center justify-center text-white shadow-md group-hover:bg-primary-700 transition">
                            <!-- Quran/Emblem Icon -->
                            <svg class="w-6 h-6 text-secondary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="block font-heading font-bold text-lg text-primary-700 leading-tight">Yanbu'ul Quran 1</span>
                            <span class="block text-xs font-semibold text-secondary-500 uppercase tracking-widest">Pati • Jawa Tengah</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation Menu -->
                <div class="hidden lg:flex lg:items-center lg:space-x-1">
                    <a href="{{ url('/') }}" 
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->is('/') ? 'text-primary-700 font-semibold bg-primary-50' : 'text-gray-700 hover:text-primary-600 hover:bg-gray-50' }}">
                        Beranda
                    </a>

                    <!-- Profil Dropdown -->
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button class="inline-flex items-center px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->is('profil*') ? 'text-primary-700 font-semibold bg-primary-50' : 'text-gray-700 hover:text-primary-600 hover:bg-gray-50' }}">
                            <span>Profil</span>
                            <svg class="ml-1.5 w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-1"
                             class="absolute left-0 mt-1 w-52 rounded-xl shadow-lg bg-white ring-1 ring-black/5 py-2 z-50 divide-y divide-gray-50">
                            <a href="{{ url('/profil/sejarah') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-700">Sejarah Pondok</a>
                            <a href="{{ url('/profil/visi-misi') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-700">Visi & Misi</a>
                            <a href="{{ url('/profil/kepengurusan') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-700">Struktur Pengurus</a>
                            <a href="{{ url('/profil/fasilitas') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-700">Fasilitas Pondok</a>
                        </div>
                    </div>

                    <!-- Akademik Dropdown -->
                    <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button class="inline-flex items-center px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->is('akademik*') ? 'text-primary-700 font-semibold bg-primary-50' : 'text-gray-700 hover:text-primary-600 hover:bg-gray-50' }}">
                            <span>Akademik</span>
                            <svg class="ml-1.5 w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-1"
                             class="absolute left-0 mt-1 w-56 rounded-xl shadow-lg bg-white ring-1 ring-black/5 py-2 z-50 divide-y divide-gray-50">
                            <a href="{{ url('/akademik/tahfidz') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-700">Program Tahfidzul Qur'an</a>
                            <a href="{{ url('/akademik/kurikulum') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-700">Kurikulum & Kitab Salaf</a>
                            <a href="{{ url('/akademik/ekstrakurikuler') }}" class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-700">Kegiatan Ekstrakurikuler</a>
                        </div>
                    </div>

                    <a href="{{ url('/berita') }}" 
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->is('berita*') ? 'text-primary-700 font-semibold bg-primary-50' : 'text-gray-700 hover:text-primary-600 hover:bg-gray-50' }}">
                        Berita
                    </a>

                    <a href="{{ url('/galeri') }}" 
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->is('galeri*') ? 'text-primary-700 font-semibold bg-primary-50' : 'text-gray-700 hover:text-primary-600 hover:bg-gray-50' }}">
                        Galeri
                    </a>

                    <a href="{{ url('/kontak') }}" 
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->is('kontak*') ? 'text-primary-700 font-semibold bg-primary-50' : 'text-gray-700 hover:text-primary-600 hover:bg-gray-50' }}">
                        Kontak
                    </a>
                </div>

                <!-- Right Action Button (Desktop) -->
                <div class="hidden lg:flex lg:items-center">
                    <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281234567890' }}?text={{ urlencode($settings['whatsapp_default_message'] ?? 'Halo Admin') }}" 
                       target="_blank" rel="noopener"
                       class="inline-flex items-center px-4 py-2.5 rounded-xl font-semibold text-sm text-white bg-primary-600 hover:bg-primary-700 shadow-sm hover:shadow transition transform active:scale-95">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        <span>Hubungi Kami</span>
                    </a>
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="flex items-center lg:hidden">
                    <button @click="mobileMenu = !mobileMenu" 
                            type="button" 
                            class="inline-flex items-center justify-center p-2.5 rounded-xl text-gray-700 hover:text-primary-600 hover:bg-gray-100 transition focus:outline-none"
                            aria-label="Buka Menu">
                        <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        <svg x-show="mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Panel -->
        <div x-show="mobileMenu" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="lg:hidden border-t border-gray-100 bg-white px-4 pt-2 pb-6 space-y-1 shadow-xl">
            
            <a href="{{ url('/') }}" class="block px-3 py-2.5 rounded-lg text-base font-medium {{ request()->is('/') ? 'text-primary-700 font-semibold bg-primary-50' : 'text-gray-700 hover:bg-gray-50' }}">
                Beranda
            </a>

            <!-- Mobile Profil Accordion -->
            <div>
                <button @click="profilOpen = !profilOpen" class="w-full flex justify-between items-center px-3 py-2.5 rounded-lg text-base font-medium text-gray-700 hover:bg-gray-50">
                    <span>Profil</span>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': profilOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="profilOpen" class="pl-4 pr-2 py-1 space-y-1 bg-gray-50/70 rounded-lg mt-1">
                    <a href="{{ url('/profil/sejarah') }}" class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-700">Sejarah Pondok</a>
                    <a href="{{ url('/profil/visi-misi') }}" class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-700">Visi & Misi</a>
                    <a href="{{ url('/profil/kepengurusan') }}" class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-700">Struktur Pengurus</a>
                    <a href="{{ url('/profil/fasilitas') }}" class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-700">Fasilitas Pondok</a>
                </div>
            </div>

            <!-- Mobile Akademik Accordion -->
            <div>
                <button @click="akademikOpen = !akademikOpen" class="w-full flex justify-between items-center px-3 py-2.5 rounded-lg text-base font-medium text-gray-700 hover:bg-gray-50">
                    <span>Akademik</span>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': akademikOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="akademikOpen" class="pl-4 pr-2 py-1 space-y-1 bg-gray-50/70 rounded-lg mt-1">
                    <a href="{{ url('/akademik/tahfidz') }}" class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-700">Program Tahfidzul Qur'an</a>
                    <a href="{{ url('/akademik/kurikulum') }}" class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-700">Kurikulum & Kitab Salaf</a>
                    <a href="{{ url('/akademik/ekstrakurikuler') }}" class="block px-3 py-2 text-sm text-gray-600 hover:text-primary-700">Kegiatan Ekstrakurikuler</a>
                </div>
            </div>

            <a href="{{ url('/berita') }}" class="block px-3 py-2.5 rounded-lg text-base font-medium {{ request()->is('berita*') ? 'text-primary-700 font-semibold bg-primary-50' : 'text-gray-700 hover:bg-gray-50' }}">
                Berita & Informasi
            </a>

            <a href="{{ url('/galeri') }}" class="block px-3 py-2.5 rounded-lg text-base font-medium {{ request()->is('galeri*') ? 'text-primary-700 font-semibold bg-primary-50' : 'text-gray-700 hover:bg-gray-50' }}">
                Galeri Dokumentasi
            </a>

            <a href="{{ url('/kontak') }}" class="block px-3 py-2.5 rounded-lg text-base font-medium {{ request()->is('kontak*') ? 'text-primary-700 font-semibold bg-primary-50' : 'text-gray-700 hover:bg-gray-50' }}">
                Kontak & Lokasi
            </a>

            <div class="pt-4 border-t border-gray-100">
                <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281234567890' }}?text={{ urlencode($settings['whatsapp_default_message'] ?? 'Halo Admin') }}" 
                   target="_blank" rel="noopener"
                   class="w-full flex items-center justify-center px-4 py-3 rounded-xl font-semibold text-white bg-primary-600 hover:bg-primary-700 transition">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    <span>Hubungi via WhatsApp</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Page Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-primary-950 text-gray-300 pt-16 pb-8 border-t border-primary-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-primary-800/60">
                <!-- Col 1: School Identity -->
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-xl bg-primary-700 flex items-center justify-center text-secondary-400 font-bold">
                            YQ
                        </div>
                        <div>
                            <h3 class="font-heading font-bold text-lg text-white">Yanbu'ul Quran 1</h3>
                            <span class="text-xs text-secondary-400 font-medium tracking-wider">PATI • JAWA TENGAH</span>
                        </div>
                    </div>
                    <p class="font-arabic text-xl text-secondary-300 leading-relaxed" dir="rtl">
                        {{ $settings['arabic_name'] ?? 'مَعْهَدُ يَنْبُوْعِ الْقُرْآنِ ١ بَاتِي' }}
                    </p>
                    <p class="text-sm text-gray-400 leading-relaxed">
                        {{ $settings['school_tagline'] ?? "Lembaga pendidikan Islam berfokus pada tahfidzul Qur'an 30 juz, penguasaan kitab salaf, dan pembentukan karakter mulia." }}
                    </p>
                </div>

                <!-- Col 2: Navigation Links -->
                <div>
                    <h4 class="font-heading font-semibold text-white text-base mb-4 relative pb-2 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-10 after:h-0.5 after:bg-secondary-400">
                        Navigasi Utama
                    </h4>
                    <ul class="space-y-2.5 text-sm text-gray-400">
                        <li><a href="{{ url('/') }}" class="hover:text-secondary-300 transition flex items-center"><span class="text-secondary-400 mr-2">›</span> Beranda</a></li>
                        <li><a href="{{ url('/profil/sejarah') }}" class="hover:text-secondary-300 transition flex items-center"><span class="text-secondary-400 mr-2">›</span> Sejarah Pondok</a></li>
                        <li><a href="{{ url('/profil/visi-misi') }}" class="hover:text-secondary-300 transition flex items-center"><span class="text-secondary-400 mr-2">›</span> Visi & Misi</a></li>
                        <li><a href="{{ url('/profil/kepengurusan') }}" class="hover:text-secondary-300 transition flex items-center"><span class="text-secondary-400 mr-2">›</span> Struktur Pengurus</a></li>
                        <li><a href="{{ url('/profil/fasilitas') }}" class="hover:text-secondary-300 transition flex items-center"><span class="text-secondary-400 mr-2">›</span> Fasilitas</a></li>
                    </ul>
                </div>

                <!-- Col 3: Programs -->
                <div>
                    <h4 class="font-heading font-semibold text-white text-base mb-4 relative pb-2 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-10 after:h-0.5 after:bg-secondary-400">
                        Program Pendidikan
                    </h4>
                    <ul class="space-y-2.5 text-sm text-gray-400">
                        <li><a href="{{ url('/akademik/tahfidz') }}" class="hover:text-secondary-300 transition flex items-center"><span class="text-secondary-400 mr-2">›</span> Tahfidzul Qur'an 30 Juz</a></li>
                        <li><a href="{{ url('/akademik/kurikulum') }}" class="hover:text-secondary-300 transition flex items-center"><span class="text-secondary-400 mr-2">›</span> Kajian Kitab Salaf (Turats)</a></li>
                        <li><a href="{{ url('/akademik/kurikulum') }}" class="hover:text-secondary-300 transition flex items-center"><span class="text-secondary-400 mr-2">›</span> Pendidikan Formal Terpadu</a></li>
                        <li><a href="{{ url('/akademik/ekstrakurikuler') }}" class="hover:text-secondary-300 transition flex items-center"><span class="text-secondary-400 mr-2">›</span> Retorika Dakwah 3 Bahasa</a></li>
                        <li><a href="{{ url('/galeri') }}" class="hover:text-secondary-300 transition flex items-center"><span class="text-secondary-400 mr-2">›</span> Dokumentasi Kegiatan Santri</a></li>
                    </ul>
                </div>

                <!-- Col 4: Contact & Social -->
                <div>
                    <h4 class="font-heading font-semibold text-white text-base mb-4 relative pb-2 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-10 after:h-0.5 after:bg-secondary-400">
                        Hubungi Kami
                    </h4>
                    <div class="space-y-3 text-sm text-gray-400 mb-5">
                        <p class="flex items-start">
                            <svg class="w-5 h-5 text-secondary-400 mr-2.5 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            <span>{{ $settings['address'] ?? 'Jl. Raya Pati - Tayu, Pati, Jawa Tengah' }}</span>
                        </p>
                        <p class="flex items-center">
                            <svg class="w-5 h-5 text-secondary-400 mr-2.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span>+{{ $settings['whatsapp_number'] ?? '62 812-3456-7890' }}</span>
                        </p>
                        <p class="flex items-center">
                            <svg class="w-5 h-5 text-secondary-400 mr-2.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>{{ $settings['email'] ?? 'info@yqbs.sch.id' }}</span>
                        </p>
                    </div>

                    <!-- Social Icons -->
                    <div class="flex items-center space-x-3 pt-2">
                        @if(!empty($settings['instagram']))
                            <a href="{{ $settings['instagram'] }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-primary-900 hover:bg-primary-700 text-gray-300 hover:text-white flex items-center justify-center transition" aria-label="Instagram">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                        @endif
                        @if(!empty($settings['youtube']))
                            <a href="{{ $settings['youtube'] }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-primary-900 hover:bg-primary-700 text-gray-300 hover:text-white flex items-center justify-center transition" aria-label="YouTube">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            </a>
                        @endif
                        @if(!empty($settings['facebook']))
                            <a href="{{ $settings['facebook'] }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-primary-900 hover:bg-primary-700 text-gray-300 hover:text-white flex items-center justify-center transition" aria-label="Facebook">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div class="pt-8 flex flex-col sm:flex-row justify-between items-center text-xs text-gray-400 space-y-3 sm:space-y-0">
                <p>&copy; {{ date('Y') }} {{ $settings['school_name'] ?? "Yanbu'ul Quran 1 Pati" }}. Seluruh Hak Cipta Dilindungi.</p>
                <p class="text-gray-400">Pondok Pesantren Tahfidzul Qur'an • Pati, Jawa Tengah</p>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Floating Action Button -->
    <aside aria-label="Chat WhatsApp" class="fixed bottom-6 right-6 z-50">
        <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281234567890' }}?text={{ urlencode($settings['whatsapp_default_message'] ?? 'Assalamu\'alaikum Warahmatullahi Wabarakatuh') }}"
           target="_blank" rel="noopener"
           class="group relative flex items-center justify-center w-14 h-14 bg-emerald-500 hover:bg-emerald-600 text-white rounded-full shadow-2xl transition-all duration-300 transform hover:scale-110 active:scale-95 focus:outline-none focus:ring-4 focus:ring-emerald-300"
           aria-label="Konsultasi WhatsApp">
            <!-- Pulsing Ring -->
            <span class="absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-60 animate-ping"></span>
            
            <!-- WhatsApp SVG Icon -->
            <svg class="w-7 h-7 relative z-10" fill="currentColor" viewBox="0 0 24 24">
                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
            </svg>
            
            <!-- Tooltip text on hover -->
            <span class="absolute right-16 bg-gray-900 text-white text-xs font-semibold px-3 py-1.5 rounded-lg shadow-lg opacity-0 pointer-events-none group-hover:opacity-100 transition duration-200 whitespace-nowrap">
                Tanya Kami via WhatsApp
            </span>
        </a>
    </aside>

    @stack('scripts')
</body>
</html>
