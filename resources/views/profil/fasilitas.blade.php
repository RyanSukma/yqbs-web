@extends('layouts.app')

<x-meta-tags
    title="Fasilitas Pondok"
    description="Fasilitas Pondok Pesantren Yanbu'ul Quran 1 Pati: masjid, asrama, ruang belajar, dan sarana pendukung."
/>

@section('content')

    <div class="surface-dark bg-primary-950 border-b border-primary-900 text-white py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Profil', 'url' => null], ['label' => 'Fasilitas Pondok']]" class="mb-4" />
            <h1 class="font-heading font-semibold text-3xl sm:text-4xl text-white leading-tight tracking-tight">
                Fasilitas Pondok Pesantren
            </h1>
            <p class="mt-3 text-stone-300 text-base sm:text-lg max-w-2xl">
                Lingkungan ibadah, asrama, dan ruang belajar yang menunjang aktivitas santri.
            </p>
        </div>
    </div>

    <section class="py-12 lg:py-20 bg-[#FAF9F5]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if($fasilitasPhotos->isNotEmpty())

                <div
                    x-data="{
                        open: false,
                        activeIndex: 0,
                        lastTrigger: null,
                        photos: {{ Js::from($fasilitasPhotos->map(fn($g) => [
                            'src'   => $g->image_url,
                            'thumb' => $g->thumbnail_url,
                            'title' => $g->title,
                            'desc'  => $g->description,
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
                        @foreach($fasilitasPhotos as $index => $photo)
                            <button
                                type="button"
                                @click="openLightbox({{ $index }}, $el)"
                                class="group bg-white rounded-lg border border-stone-200 hover:border-primary-700 overflow-hidden text-left flex flex-col transition-colors"
                                aria-label="Perbesar foto fasilitas: {{ $photo->title }}"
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
                                <div class="p-4 flex-1 flex flex-col justify-between gap-1 w-full border-t border-stone-200">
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
                        aria-label="Pratinjau foto fasilitas"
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

                        <div class="max-w-4xl w-full mx-14 sm:mx-20">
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
                                        <p class="text-white font-semibold text-base" x-text="photo.title"></p>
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
                    <h2 class="font-heading font-semibold text-lg text-stone-900">Foto fasilitas belum tersedia</h2>
                    <p class="text-sm text-stone-700 leading-relaxed">
                        Dokumentasi fasilitas pondok belum ditambahkan melalui panel Admin pada kategori Fasilitas. Silakan kunjungi atau hubungi sekretariat untuk jadwal survei lokasi.
                    </p>
                    <x-button href="{{ route('kontak.index') }}" variant="outline" size="sm">Atur Jadwal Kunjungan</x-button>
                </div>
            @endif

        </div>
    </section>

    <div class="bg-white border-t border-stone-200 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold text-stone-700 mb-3">Halaman profil lainnya</p>
            <div class="flex flex-wrap gap-3">
                <x-button href="{{ route('profil.show', 'sejarah') }}" variant="outline" size="sm">Sejarah Pondok</x-button>
                <x-button href="{{ route('profil.show', 'visi-misi') }}" variant="outline" size="sm">Visi &amp; Misi</x-button>
                <x-button href="{{ route('profil.show', 'kepengurusan') }}" variant="outline" size="sm">Struktur Pengurus</x-button>
            </div>
        </div>
    </div>

@endsection
