@extends('layouts.app')

<x-meta-tags
    title="Galeri Dokumentasi"
    description="Dokumentasi foto kegiatan, fasilitas, dan lingkungan Pondok Pesantren Yanbu'ul Quran 1 Pati"
/>

@section('content')

    <div class="surface-dark bg-primary-950 border-b border-primary-900 text-white py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Galeri Dokumentasi']]" class="mb-4" />
            <h1 class="font-heading font-semibold text-3xl sm:text-4xl text-white leading-tight tracking-tight">
                Galeri Dokumentasi
            </h1>
            <p class="mt-3 text-stone-300 text-base sm:text-lg max-w-2xl">
                Foto kegiatan, fasilitas, dan suasana keseharian santri.
            </p>
        </div>
    </div>

    @if($categories->isNotEmpty())
        <div class="border-b border-stone-200 bg-white sticky top-[72px] z-30">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <nav class="flex items-center gap-1 overflow-x-auto" aria-label="Filter kategori galeri">
                    <a
                        href="{{ route('galeri.index') }}"
                        class="whitespace-nowrap min-h-11 px-4 inline-flex items-center text-sm font-semibold transition-colors border-b-2
                            {{ $activeCategory === null
                                ? 'border-primary-700 text-primary-800 bg-primary-50/70'
                                : 'border-transparent text-stone-600 hover:text-primary-800 hover:border-stone-300' }}"
                        aria-current="{{ $activeCategory === null ? 'page' : 'false' }}"
                    >
                        Semua
                    </a>
                    @foreach($categories as $category)
                        <a
                            href="{{ route('galeri.index', ['kategori' => $category->slug]) }}"
                            class="whitespace-nowrap min-h-11 px-4 inline-flex items-center text-sm font-semibold transition-colors border-b-2
                                {{ $activeCategory?->id === $category->id
                                    ? 'border-primary-700 text-primary-800 bg-primary-50/70'
                                    : 'border-transparent text-stone-600 hover:text-primary-800 hover:border-stone-300' }}"
                            aria-current="{{ $activeCategory?->id === $category->id ? 'page' : 'false' }}"
                        >
                            {{ $category->name }}
                        </a>
                    @endforeach
                </nav>
            </div>
        </div>
    @endif

    <section class="py-12 lg:py-20 bg-[#FAF9F5]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if($galleries->isNotEmpty())

                <div
                    x-data="{
                        open: false,
                        activeIndex: 0,
                        lastTrigger: null,
                        photos: {{ Js::from($galleries->map(fn($g) => [
                            'src'      => $g->image_url,
                            'thumb'    => $g->thumbnail_url,
                            'title'    => $g->title,
                            'desc'     => $g->description,
                            'category' => $g->category?->name,
                        ])) }},
                        openLightbox(index, el) {
                            this.lastTrigger = el;
                            this.activeIndex = index;
                            this.open = true;
                            document.body.style.overflow = 'hidden';
                            this.$nextTick(() => this.$refs.closeBtn?.focus());
                        },
                        closeLightbox() {
                            if (!this.open) return;
                            this.open = false;
                            document.body.style.overflow = '';
                            this.$nextTick(() => this.lastTrigger?.focus());
                        },
                        prev() { this.activeIndex = (this.activeIndex - 1 + this.photos.length) % this.photos.length; },
                        next() { this.activeIndex = (this.activeIndex + 1) % this.photos.length; }
                    }"
                    @keydown.escape.window="closeLightbox()"
                    @keydown.arrow-left.window="open && prev()"
                    @keydown.arrow-right.window="open && next()"
                >
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($galleries as $index => $photo)
                            <button
                                type="button"
                                @click="openLightbox({{ $index }}, $el)"
                                class="group bg-white rounded-lg border border-stone-200 hover:border-primary-700 overflow-hidden text-left flex flex-col transition-colors"
                                aria-label="Perbesar foto: {{ $photo->title }}"
                            >
                                <div class="relative aspect-[4/3] w-full overflow-hidden bg-stone-100" x-data="{ imgError: false }">
                                    <img
                                        x-show="!imgError"
                                        x-on:error="imgError = true"
                                        src="{{ $photo->thumbnail_url }}"
                                        alt="{{ $photo->title }}"
                                        width="1200"
                                        height="900"
                                        loading="lazy"
                                        decoding="async"
                                        class="w-full h-full object-cover"
                                    >
                                    <div x-cloak x-show="imgError" class="w-full h-full flex items-center justify-center p-4 text-center bg-stone-100">
                                        <span class="text-xs font-medium text-stone-600">Foto tidak dapat dimuat.</span>
                                    </div>
                                </div>
                                <div class="p-4 flex-1 flex flex-col gap-1 w-full border-t border-stone-200">
                                    @if($photo->category)
                                        <span class="text-xs font-semibold text-primary-700">
                                            {{ $photo->category->name }}
                                        </span>
                                    @endif
                                    <span class="font-heading font-semibold text-sm text-stone-900 group-hover:text-primary-800 transition-colors leading-snug">
                                        {{ $photo->title }}
                                    </span>
                                    @if($photo->description)
                                        <span class="text-xs text-stone-600 line-clamp-2">{{ $photo->description }}</span>
                                    @endif
                                </div>
                            </button>
                        @endforeach
                    </div>

                    <div
                        x-cloak
                        x-show="open"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        class="surface-dark fixed inset-0 z-50 bg-[#141414]/95 flex items-center justify-center p-4"
                        @click.self="closeLightbox()"
                        role="dialog"
                        aria-modal="true"
                        aria-label="Pratinjau foto galeri"
                    >
                        <button
                            x-ref="closeBtn"
                            type="button"
                            @click="closeLightbox()"
                            class="absolute top-4 right-4 min-w-11 min-h-11 px-3 text-white bg-primary-900 hover:bg-primary-800 border border-primary-700 rounded-lg inline-flex items-center gap-1.5 text-sm font-medium transition-colors z-10"
                            aria-label="Tutup pratinjau foto"
                        >
                            <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            <span class="hidden sm:inline">Tutup</span>
                        </button>

                        <button
                            type="button"
                            @click.stop="prev()"
                            class="absolute left-3 sm:left-6 min-w-11 min-h-11 text-white bg-primary-900 hover:bg-primary-800 border border-primary-700 rounded-lg inline-flex items-center justify-center transition-colors z-10"
                            aria-label="Foto sebelumnya"
                        >
                            <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>

                        <div class="max-w-5xl w-full mx-14 sm:mx-20">
                            <template x-for="(photo, i) in photos" :key="i">
                                <div x-show="activeIndex === i" class="text-center">
                                    <img
                                        :src="photo.src"
                                        :alt="photo.title"
                                        width="1200"
                                        height="900"
                                        class="max-h-[72vh] w-auto mx-auto rounded-lg border border-stone-700 object-contain bg-[#0D1A11]"
                                    >
                                    <div class="mt-4 space-y-1">
                                        <p x-show="photo.category" class="inline-block text-xs font-semibold bg-primary-900 text-secondary-300 border border-primary-700 px-2.5 py-0.5 rounded-md" x-text="photo.category"></p>
                                        <p class="text-white font-semibold text-base sm:text-lg" x-text="photo.title"></p>
                                        <p class="text-stone-300 text-sm" x-text="photo.desc" x-show="photo.desc"></p>
                                        <p class="text-stone-300 text-xs pt-1">
                                            Foto <span x-text="activeIndex + 1"></span> dari <span x-text="photos.length"></span>
                                        </p>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <button
                            type="button"
                            @click.stop="next()"
                            class="absolute right-3 sm:right-6 min-w-11 min-h-11 text-white bg-primary-900 hover:bg-primary-800 border border-primary-700 rounded-lg inline-flex items-center justify-center transition-colors z-10"
                            aria-label="Foto berikutnya"
                        >
                            <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>

                </div>

            @else
                <div class="rounded-lg border border-stone-200 bg-white p-8 text-center space-y-3 max-w-xl mx-auto">
                    <h2 class="font-heading font-semibold text-lg text-stone-900">
                        {{ $activeCategory ? 'Belum ada foto di kategori ini' : 'Belum ada foto galeri' }}
                    </h2>
                    <p class="text-sm text-stone-700 leading-relaxed">
                        {{ $activeCategory ? 'Coba pilih kategori lain atau tampilkan semua dokumentasi yang tersedia.' : 'Dokumentasi foto belum ditambahkan melalui panel Admin.' }}
                    </p>
                    <div class="pt-1">
                        @if($activeCategory)
                            <x-button href="{{ route('galeri.index') }}" variant="outline" size="sm">Lihat Semua Foto</x-button>
                        @else
                            <x-button href="{{ route('kontak.index') }}" variant="outline" size="sm">Hubungi Sekretariat</x-button>
                        @endif
                    </div>
                </div>
            @endif

        </div>
    </section>

@endsection
