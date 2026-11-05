@extends('layouts.app')

<x-meta-tags
    title="Fasilitas Pondok"
    description="Fasilitas lengkap Pondok Pesantren Yanbu'ul Quran 1 Pati — masjid, asrama, kelas, dan sarana pendukung"
/>

@section('content')

    {{-- Page Header --}}
    <div class="bg-gradient-to-br from-primary-900 via-primary-800 to-primary-950 text-white py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Profil', 'url' => null], ['label' => 'Fasilitas Pondok']]"
                          class="text-gray-400 mb-4 [&_a]:text-gray-300 [&_a:hover]:text-white [&_svg]:text-gray-500" />
            <h1 class="font-heading font-bold text-3xl sm:text-4xl lg:text-5xl text-white leading-tight">
                Fasilitas Pondok Pesantren
            </h1>
            <p class="mt-3 text-gray-300 text-base sm:text-lg max-w-2xl">
                Lingkungan yang nyaman dan kondusif untuk menunjang proses pembelajaran para santri.
            </p>
        </div>
    </div>

    {{-- Photo Grid --}}
    <section class="py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if($fasilitasPhotos->isNotEmpty())

                {{-- Lightbox Gallery --}}
                <div
                    x-data="{
                        open: false,
                        activeIndex: 0,
                        photos: {{ Js::from($fasilitasPhotos->map(fn($g) => [
                            'src'   => Str::startsWith($g->image_path, 'http')
                                        ? $g->image_path
                                        : asset('storage/' . $g->image_path),
                            'thumb' => Str::startsWith($g->thumbnail_path ?? $g->image_path, 'http')
                                        ? ($g->thumbnail_path ?? $g->image_path)
                                        : asset('storage/' . ($g->thumbnail_path ?? $g->image_path)),
                            'title' => $g->title,
                            'desc'  => $g->description,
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
                    {{-- Grid --}}
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($fasilitasPhotos as $index => $photo)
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
                                <div class="absolute inset-0 bg-primary-900/0 group-hover:bg-primary-900/40 transition-colors duration-300 flex items-end">
                                    <div class="p-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 w-full">
                                        <p class="text-white text-xs font-semibold line-clamp-2">{{ $photo->title }}</p>
                                    </div>
                                </div>
                                <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <span class="bg-white/90 backdrop-blur-sm rounded-lg p-1.5 block">
                                        <svg class="w-4 h-4 text-primary-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                        class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4"
                        @click.self="closeLightbox()"
                        role="dialog"
                        aria-modal="true"
                        aria-label="Tampilan foto"
                    >
                        {{-- Close --}}
                        <button
                            type="button"
                            @click="closeLightbox()"
                            class="absolute top-4 right-4 text-white/80 hover:text-white bg-white/10 hover:bg-white/20 rounded-xl p-2.5 transition focus:outline-none focus:ring-2 focus:ring-white"
                            aria-label="Tutup"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>

                        {{-- Prev --}}
                        <button
                            type="button"
                            @click.stop="prev()"
                            class="absolute left-2 sm:left-6 text-white/80 hover:text-white bg-white/10 hover:bg-white/20 rounded-xl p-3 transition focus:outline-none focus:ring-2 focus:ring-white"
                            aria-label="Sebelumnya"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>

                        {{-- Image --}}
                        <div class="max-w-4xl w-full mx-12 sm:mx-20">
                            <template x-for="(photo, i) in photos" :key="i">
                                <div x-show="activeIndex === i">
                                    <img
                                        :src="photo.src"
                                        :alt="photo.title"
                                        class="w-full max-h-[75vh] object-contain rounded-xl shadow-2xl mx-auto"
                                    >
                                    <div class="mt-4 text-center">
                                        <p class="text-white font-semibold text-base" x-text="photo.title"></p>
                                        <p class="text-gray-400 text-sm mt-1" x-text="photo.desc" x-show="photo.desc"></p>
                                        <p class="text-gray-500 text-xs mt-2">
                                            <span x-text="activeIndex + 1"></span> / <span x-text="photos.length"></span>
                                        </p>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{-- Next --}}
                        <button
                            type="button"
                            @click.stop="next()"
                            class="absolute right-2 sm:right-6 text-white/80 hover:text-white bg-white/10 hover:bg-white/20 rounded-xl p-3 transition focus:outline-none focus:ring-2 focus:ring-white"
                            aria-label="Berikutnya"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>
                </div>

            @else
                {{-- Empty state --}}
                <div class="text-center py-20">
                    <svg class="mx-auto w-20 h-20 text-gray-200 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <p class="text-gray-400 text-lg font-medium">Foto fasilitas sedang dipersiapkan.</p>
                    <p class="text-gray-400 text-sm mt-2">Silakan kunjungi pondok kami secara langsung.</p>
                </div>
            @endif

        </div>
    </section>

    {{-- Navigation to other profile sections --}}
    <div class="bg-gray-50 border-t border-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest mb-4">Halaman Profil Lainnya</p>
            <div class="flex flex-wrap gap-3">
                <x-button href="{{ route('profil.show', 'sejarah') }}" variant="outline" size="sm">Sejarah Pondok</x-button>
                <x-button href="{{ route('profil.show', 'visi-misi') }}" variant="outline" size="sm">Visi &amp; Misi</x-button>
                <x-button href="{{ route('profil.show', 'kepengurusan') }}" variant="outline" size="sm">Struktur Pengurus</x-button>
            </div>
        </div>
    </div>

@endsection
