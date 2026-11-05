@extends('layouts.app')

<x-meta-tags
    title="Galeri Dokumentasi"
    description="Dokumentasi foto kegiatan, fasilitas, dan lingkungan Pondok Pesantren Yanbu'ul Quran 1 Pati"
/>

@section('content')

    {{-- Page Header --}}
    <div class="bg-gradient-to-br from-primary-900 via-primary-800 to-primary-950 text-white py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Galeri Dokumentasi']]"
                          class="text-gray-400 mb-4 [&_a]:text-gray-300 [&_a:hover]:text-white [&_svg]:text-gray-500" />
            <h1 class="font-heading font-bold text-3xl sm:text-4xl lg:text-5xl text-white leading-tight">
                Galeri Dokumentasi
            </h1>
            <p class="mt-3 text-gray-300 text-base sm:text-lg">
                Foto-foto kegiatan, fasilitas, dan suasana kehidupan santri.
            </p>
        </div>
    </div>

    {{-- Category Filter --}}
    @if($categories->isNotEmpty())
        <div class="border-b border-gray-200 bg-white sticky top-20 z-30 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <nav class="flex items-center space-x-1 overflow-x-auto py-1 scrollbar-hide" aria-label="Filter kategori galeri">
                    <a
                        href="{{ route('galeri.index') }}"
                        class="whitespace-nowrap px-4 py-3 text-sm font-semibold rounded-t-lg transition border-b-2
                            {{ $activeCategory === null
                                ? 'border-primary-600 text-primary-700 bg-primary-50'
                                : 'border-transparent text-gray-600 hover:text-primary-600 hover:border-primary-300' }}"
                        aria-current="{{ $activeCategory === null ? 'page' : 'false' }}"
                    >
                        Semua
                    </a>
                    @foreach($categories as $category)
                        <a
                            href="{{ route('galeri.index', ['kategori' => $category->slug]) }}"
                            class="whitespace-nowrap px-4 py-3 text-sm font-semibold rounded-t-lg transition border-b-2
                                {{ $activeCategory?->id === $category->id
                                    ? 'border-primary-600 text-primary-700 bg-primary-50'
                                    : 'border-transparent text-gray-600 hover:text-primary-600 hover:border-primary-300' }}"
                            aria-current="{{ $activeCategory?->id === $category->id ? 'page' : 'false' }}"
                        >
                            {{ $category->name }}
                        </a>
                    @endforeach
                </nav>
            </div>
        </div>
    @endif

    {{-- Gallery Grid with Lightbox --}}
    <section class="py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if($galleries->isNotEmpty())

                <div
                    x-data="{
                        open: false,
                        activeIndex: 0,
                        photos: {{ Js::from($galleries->map(fn($g) => [
                            'src'   => Str::startsWith($g->image_path, 'http')
                                        ? $g->image_path
                                        : asset('storage/' . $g->image_path),
                            'thumb' => Str::startsWith($g->thumbnail_path ?? $g->image_path, 'http')
                                        ? ($g->thumbnail_path ?? $g->image_path)
                                        : asset('storage/' . ($g->thumbnail_path ?? $g->image_path)),
                            'title'    => $g->title,
                            'desc'     => $g->description,
                            'category' => $g->category?->name,
                        ])) }},
                        openLightbox(index) {
                            this.activeIndex = index;
                            this.open = true;
                            document.body.style.overflow = 'hidden';
                        },
                        closeLightbox() {
                            this.open = false;
                            document.body.style.overflow = '';
                        },
                        prev() { this.activeIndex = (this.activeIndex - 1 + this.photos.length) % this.photos.length; },
                        next() { this.activeIndex = (this.activeIndex + 1) % this.photos.length; }
                    }"
                    @keydown.escape.window="closeLightbox()"
                    @keydown.arrow-left.window="open && prev()"
                    @keydown.arrow-right.window="open && next()"
                >
                    {{-- Photo Grid --}}
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($galleries as $index => $photo)
                            <button
                                type="button"
                                @click="openLightbox({{ $index }})"
                                class="group relative aspect-square rounded-2xl overflow-hidden bg-primary-100 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
                                aria-label="Lihat foto: {{ $photo->title }}"
                            >
                                <img
                                    src="{{ Str::startsWith($photo->thumbnail_path ?? $photo->image_path, 'http')
                                        ? ($photo->thumbnail_path ?? $photo->image_path)
                                        : asset('storage/' . ($photo->thumbnail_path ?? $photo->image_path)) }}"
                                    alt="{{ $photo->title }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                >
                                {{-- Hover Overlay --}}
                                <div class="absolute inset-0 bg-primary-900/0 group-hover:bg-primary-900/50 transition-colors duration-300 flex flex-col items-start justify-end">
                                    <div class="p-3 sm:p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 w-full">
                                        @if($photo->category)
                                            <span class="inline-block text-[10px] font-bold uppercase tracking-wider bg-secondary-400 text-gray-900 px-2 py-0.5 rounded mb-1">
                                                {{ $photo->category->name }}
                                            </span>
                                        @endif
                                        <p class="text-white text-xs sm:text-sm font-semibold line-clamp-2 leading-snug">
                                            {{ $photo->title }}
                                        </p>
                                    </div>
                                </div>
                                {{-- Zoom Icon --}}
                                <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <span class="bg-white/90 backdrop-blur-sm rounded-lg p-1.5 block">
                                        <svg class="w-3.5 h-3.5 text-primary-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
                                        </svg>
                                    </span>
                                </div>
                            </button>
                        @endforeach
                    </div>

                    {{-- Lightbox Modal --}}
                    <div
                        x-show="open"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        class="fixed inset-0 z-50 bg-black/92 flex items-center justify-center p-4"
                        @click.self="closeLightbox()"
                        role="dialog"
                        aria-modal="true"
                        aria-label="Tampilan foto galeri"
                    >
                        {{-- Close Button --}}
                        <button
                            type="button"
                            @click="closeLightbox()"
                            class="absolute top-4 right-4 text-white/80 hover:text-white bg-white/10 hover:bg-white/20 rounded-xl p-2.5 transition focus:outline-none focus:ring-2 focus:ring-white z-10"
                            aria-label="Tutup"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>

                        {{-- Prev Button --}}
                        <button
                            type="button"
                            @click.stop="prev()"
                            class="absolute left-2 sm:left-6 text-white/80 hover:text-white bg-white/10 hover:bg-white/20 rounded-xl p-3 transition focus:outline-none focus:ring-2 focus:ring-white z-10"
                            aria-label="Foto sebelumnya"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>

                        {{-- Image Container --}}
                        <div class="max-w-5xl w-full mx-14 sm:mx-24">
                            <template x-for="(photo, i) in photos" :key="i">
                                <div x-show="activeIndex === i" class="text-center">
                                    <img
                                        :src="photo.src"
                                        :alt="photo.title"
                                        class="max-h-[72vh] w-auto mx-auto rounded-xl shadow-2xl object-contain"
                                    >
                                    <div class="mt-4 space-y-1">
                                        <p x-show="photo.category" class="inline-block text-xs font-bold uppercase tracking-wider bg-secondary-400 text-gray-900 px-2.5 py-0.5 rounded-full" x-text="photo.category"></p>
                                        <p class="text-white font-semibold text-base sm:text-lg" x-text="photo.title"></p>
                                        <p class="text-gray-400 text-sm" x-text="photo.desc" x-show="photo.desc"></p>
                                        <p class="text-gray-500 text-xs pt-1">
                                            <span x-text="activeIndex + 1"></span> / <span x-text="photos.length"></span>
                                        </p>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{-- Next Button --}}
                        <button
                            type="button"
                            @click.stop="next()"
                            class="absolute right-2 sm:right-6 text-white/80 hover:text-white bg-white/10 hover:bg-white/20 rounded-xl p-3 transition focus:outline-none focus:ring-2 focus:ring-white z-10"
                            aria-label="Foto berikutnya"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>

                </div>

            @else
                <div class="text-center py-20">
                    <svg class="mx-auto w-20 h-20 text-gray-200 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <p class="text-gray-400 text-lg font-medium">
                        {{ $activeCategory ? 'Belum ada foto di kategori ini.' : 'Belum ada foto galeri.' }}
                    </p>
                    @if($activeCategory)
                        <x-button href="{{ route('galeri.index') }}" variant="outline" size="sm" class="mt-6">
                            Lihat Semua Foto
                        </x-button>
                    @endif
                </div>
            @endif

        </div>
    </section>

@endsection
