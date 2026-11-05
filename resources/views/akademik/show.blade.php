@extends('layouts.app')

<x-meta-tags
    :title="$pageTitle"
    :description="'Program ' . $pageTitle . ' di Pondok Pesantren Yanbu\'ul Quran 1 Pati'"
/>

@section('content')

    {{-- Page Header --}}
    <div class="bg-gradient-to-br from-primary-900 via-primary-800 to-primary-950 text-white py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Akademik', 'url' => null], ['label' => $pageTitle]]"
                          class="text-gray-400 mb-4 [&_a]:text-gray-300 [&_a:hover]:text-white [&_svg]:text-gray-500" />
            <h1 class="font-heading font-bold text-3xl sm:text-4xl lg:text-5xl text-white leading-tight">
                {{ $pageTitle }}
            </h1>
            <p class="mt-3 text-gray-300 text-base sm:text-lg max-w-2xl">
                Pondok Pesantren Yanbu'ul Quran 1 Pati — Program Pendidikan Santri
            </p>
        </div>
    </div>

    {{-- Program Type Tabs --}}
    <div class="border-b border-gray-200 bg-white sticky top-20 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex space-x-1 overflow-x-auto py-1 scrollbar-hide" aria-label="Tab program akademik">
                @foreach($programTypes as $typeSlug => $typeLabel)
                    <a
                        href="{{ route('akademik.show', $typeSlug) }}"
                        class="whitespace-nowrap px-4 py-3 text-sm font-semibold rounded-t-lg transition border-b-2
                            {{ $activeType === $typeSlug
                                ? 'border-primary-600 text-primary-700 bg-primary-50'
                                : 'border-transparent text-gray-600 hover:text-primary-600 hover:border-primary-300' }}"
                        aria-current="{{ $activeType === $typeSlug ? 'page' : 'false' }}"
                    >
                        {{ $typeLabel }}
                    </a>
                @endforeach
            </nav>
        </div>
    </div>

    {{-- Programs List --}}
    <section class="py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if($programs->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($programs as $program)
                        <article class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-gray-100 hover:border-primary-200 transition-all duration-300 flex flex-col">

                            {{-- Program Image --}}
                            @if($program->image_path)
                                <div class="aspect-video overflow-hidden bg-primary-100">
                                    <img
                                        src="{{ Str::startsWith($program->image_path, 'http') ? $program->image_path : asset('storage/' . $program->image_path) }}"
                                        alt="{{ $program->title }}"
                                        loading="lazy"
                                        class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                                    >
                                </div>
                            @else
                                <div class="aspect-video bg-gradient-to-br from-primary-800 to-primary-950 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-secondary-400/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                            @endif

                            {{-- Program Body --}}
                            <div class="p-6 sm:p-8 flex-1 flex flex-col">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold uppercase tracking-wider
                                        {{ $program->type === 'tahfidz' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : '' }}
                                        {{ $program->type === 'kurikulum' ? 'bg-blue-50 text-blue-700 border border-blue-200' : '' }}
                                        {{ $program->type === 'ekstrakurikuler' ? 'bg-amber-50 text-amber-700 border border-amber-200' : '' }}">
                                        {{ ucfirst($program->type) }}
                                    </span>
                                    @if($program->is_featured)
                                        <span class="inline-flex items-center text-xs text-secondary-600 font-semibold">
                                            <svg class="w-3.5 h-3.5 text-secondary-400 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                            Unggulan
                                        </span>
                                    @endif
                                </div>

                                <h2 class="font-heading font-bold text-xl text-gray-900 leading-snug mb-3">
                                    {{ $program->title }}
                                </h2>

                                @if($program->summary)
                                    <p class="text-gray-600 text-sm leading-relaxed mb-5 flex-1">
                                        {{ $program->summary }}
                                    </p>
                                @endif

                                @if($program->description)
                                    <div
                                        x-data="{ expanded: false }"
                                        class="mt-auto"
                                    >
                                        <div
                                            x-show="expanded"
                                            x-transition
                                            class="prose prose-sm prose-primary max-w-none text-gray-600 mb-4"
                                        >
                                            {!! $program->description !!}
                                        </div>
                                        <button
                                            type="button"
                                            @click="expanded = !expanded"
                                            class="inline-flex items-center text-sm font-semibold text-primary-600 hover:text-primary-800 transition"
                                        >
                                            <span x-text="expanded ? 'Sembunyikan' : 'Baca Selengkapnya'"></span>
                                            <svg class="w-4 h-4 ml-1.5 transition-transform duration-200" :class="{ 'rotate-180': expanded }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

            @else
                {{-- Empty state --}}
                <div class="text-center py-20">
                    <svg class="mx-auto w-20 h-20 text-gray-200 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    <p class="text-gray-400 text-lg font-medium">Program belum tersedia.</p>
                    <p class="text-gray-400 text-sm mt-2">Data program sedang dipersiapkan oleh pengurus pondok.</p>
                    <x-button href="{{ route('home') }}" variant="outline" size="sm" class="mt-6">Kembali ke Beranda</x-button>
                </div>
            @endif

        </div>
    </section>

    {{-- CTA Banner --}}
    <section class="bg-primary-50 border-t border-primary-100 py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <h3 class="font-heading font-bold text-xl sm:text-2xl text-gray-900">
                Ada Pertanyaan Seputar Program?
            </h3>
            <p class="text-gray-600 text-sm sm:text-base">
                Konsultasikan langsung dengan pengurus pondok kami melalui WhatsApp.
            </p>
            <a
                href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281234567890' }}?text={{ urlencode('Assalamu\'alaikum, saya ingin bertanya mengenai ' . $pageTitle) }}"
                target="_blank" rel="noopener"
                class="inline-flex items-center px-6 py-3 rounded-xl font-semibold text-sm text-white bg-primary-600 hover:bg-primary-700 shadow-md transition transform active:scale-95"
            >
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                </svg>
                Tanya via WhatsApp
            </a>
        </div>
    </section>

@endsection
