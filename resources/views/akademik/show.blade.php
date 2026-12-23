@extends('layouts.app')

<x-meta-tags
    :title="$pageTitle"
    :description="'Program ' . $pageTitle . ' di Pondok Pesantren Yanbu\'ul Quran 1 Pati'"
/>

@section('content')

    <div class="surface-dark bg-primary-950 border-b border-primary-900 text-white py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Akademik', 'url' => null], ['label' => $pageTitle]]" class="mb-4" />
            <h1 class="font-heading font-semibold text-3xl sm:text-4xl text-white leading-tight tracking-tight">
                {{ $pageTitle }}
            </h1>
            <p class="mt-3 text-stone-300 text-base sm:text-lg max-w-2xl">
                Program pendidikan santri Pondok Pesantren Yanbu'ul Quran 1 Pati.
            </p>
        </div>
    </div>

    <div class="border-b border-stone-200 bg-white sticky top-[72px] z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-1 overflow-x-auto" aria-label="Kategori program akademik">
                @foreach($programTypes as $typeSlug => $typeLabel)
                    <a
                        href="{{ route('akademik.show', $typeSlug) }}"
                        class="whitespace-nowrap min-h-11 px-4 inline-flex items-center text-sm font-semibold transition-colors border-b-2
                            {{ $activeType === $typeSlug
                                ? 'border-primary-700 text-primary-800 bg-primary-50/70'
                                : 'border-transparent text-stone-600 hover:text-primary-800 hover:border-stone-300' }}"
                        aria-current="{{ $activeType === $typeSlug ? 'page' : 'false' }}"
                    >
                        {{ $typeLabel }}
                    </a>
                @endforeach
            </nav>
        </div>
    </div>

    <section class="py-12 lg:py-20 bg-[#FAF9F5]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if($programs->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-start">
                    @foreach($programs as $program)
                        <article class="bg-white rounded-lg overflow-hidden border border-stone-200 flex flex-col">

                            @if($program->image_path)
                                <div class="aspect-video overflow-hidden bg-stone-100" x-data="{ imgError: false }">
                                    <img
                                        x-show="!imgError"
                                        x-on:error="imgError = true"
                                        src="{{ Str::startsWith($program->image_path, 'http') ? $program->image_path : asset('storage/' . $program->image_path) }}"
                                        alt="{{ $program->title }}"
                                        width="1200"
                                        height="675"
                                        loading="lazy"
                                        decoding="async"
                                        class="w-full h-full object-cover"
                                    >
                                    <div x-cloak x-show="imgError" class="w-full h-full flex items-center justify-center p-4 text-center bg-stone-100">
                                        <span class="text-xs font-medium text-stone-600">Gambar program tidak dapat dimuat.</span>
                                    </div>
                                </div>
                            @else
                                <div class="aspect-video bg-primary-900 flex flex-col items-center justify-center p-6 text-center">
                                    <span class="font-heading font-semibold text-base text-secondary-300 tracking-tight">{{ ucfirst($program->type) }}</span>
                                    <span class="text-xs text-stone-300 mt-1">Yanbu'ul Quran 1 Pati</span>
                                </div>
                            @endif

                            <div class="p-6 flex-1 flex flex-col">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold
                                        {{ $program->type === 'tahfidz'         ? 'bg-primary-50 text-primary-800 border border-primary-200' : '' }}
                                        {{ $program->type === 'kurikulum'       ? 'bg-secondary-50 text-secondary-800 border border-secondary-700/30' : '' }}
                                        {{ $program->type === 'ekstrakurikuler' ? 'bg-stone-100 text-stone-800 border border-stone-300' : '' }}">
                                        {{ ucfirst($program->type) }}
                                    </span>
                                    @if($program->is_featured)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-secondary-50 text-secondary-800 border border-secondary-700/30">
                                            Unggulan
                                        </span>
                                    @endif
                                </div>

                                <h2 class="font-heading font-semibold text-xl text-stone-900 leading-snug mb-2">
                                    {{ $program->title }}
                                </h2>

                                @if($program->summary)
                                    <p class="text-stone-700 text-sm leading-relaxed mb-5">
                                        {{ $program->summary }}
                                    </p>
                                @endif

                                @if($program->description)
                                    <div x-data="{ expanded: false }" class="mt-auto pt-3 border-t border-stone-200">
                                        <div
                                            id="program-detail-{{ $program->id }}"
                                            x-cloak
                                            x-show="expanded"
                                            x-transition
                                            class="prose-content text-sm mb-4"
                                        >
                                            {!! $program->description !!}
                                        </div>
                                        <button
                                            type="button"
                                            @click="expanded = !expanded"
                                            :aria-expanded="expanded.toString()"
                                            aria-controls="program-detail-{{ $program->id }}"
                                            class="min-h-11 inline-flex items-center gap-1.5 text-sm font-semibold text-primary-700 hover:text-primary-900 transition-colors"
                                        >
                                            <span x-text="expanded ? 'Sembunyikan rincian' : 'Tampilkan silabus & metode'">Tampilkan silabus &amp; metode</span>
                                            <svg aria-hidden="true" class="w-4 h-4 transition-transform duration-150" :class="{ 'rotate-180': expanded }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

            @else
                <div class="rounded-lg border border-stone-200 bg-white p-8 text-center space-y-3 max-w-xl mx-auto">
                    <h2 class="font-heading font-semibold text-lg text-stone-900">Data program belum tersedia</h2>
                    <p class="text-sm text-stone-700 leading-relaxed">
                        Belum ada rincian program untuk kategori ini di sistem. Hubungi sekretariat pondok atau kembali ke beranda untuk informasi lainnya.
                    </p>
                    <div class="flex flex-wrap justify-center gap-3 pt-1">
                        <x-button href="{{ route('kontak.index') }}" variant="primary" size="sm">Tanya Sekretariat</x-button>
                        <x-button href="{{ route('home') }}" variant="outline" size="sm">Kembali ke Beranda</x-button>
                    </div>
                </div>
            @endif

        </div>
    </section>

    <section class="bg-white border-t border-stone-200 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
            <div class="space-y-1">
                <h2 class="font-heading font-semibold text-xl text-stone-900">
                    Ada pertanyaan seputar {{ $pageTitle }}?
                </h2>
                <p class="text-stone-700 text-sm">
                    Konsultasikan jadwal, persyaratan, dan pembinaan santri langsung dengan pengurus pondok.
                </p>
            </div>
            <a
                href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281234567890' }}?text={{ urlencode('Assalamu\'alaikum, saya ingin bertanya mengenai ' . $pageTitle) }}"
                target="_blank" rel="noopener"
                class="min-h-11 px-6 shrink-0 inline-flex items-center justify-center rounded-lg font-semibold text-sm text-white bg-primary-700 hover:bg-primary-800 transition-colors"
            >
                Tanya via WhatsApp
            </a>
        </div>
    </section>

@endsection
