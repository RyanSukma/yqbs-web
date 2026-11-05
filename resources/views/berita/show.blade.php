@extends('layouts.app')

<x-meta-tags
    :title="$post->title"
    :description="$post->excerpt ?? Str::limit(strip_tags($post->content), 160)"
    :image="$post->thumbnail_path
        ? (Str::startsWith($post->thumbnail_path, 'http') ? $post->thumbnail_path : asset('storage/' . $post->thumbnail_path))
        : null"
    :url="route('berita.show', $post->slug)"
/>

<x-json-ld type="Article" :post="$post" />

@section('content')

    {{-- Page Header --}}
    <div class="bg-gradient-to-br from-primary-900 via-primary-800 to-primary-950 text-white py-12 lg:py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Berita', 'url' => route('berita.index')], ['label' => $post->title]]"
                          class="text-gray-400 mb-4 [&_a]:text-gray-300 [&_a:hover]:text-white [&_svg]:text-gray-500" />
        </div>
    </div>

    {{-- Article --}}
    <section class="py-12 lg:py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                {{-- Thumbnail --}}
                @if($post->thumbnail_path)
                    <div class="aspect-video bg-primary-100 overflow-hidden">
                        <img
                            src="{{ Str::startsWith($post->thumbnail_path, 'http') ? $post->thumbnail_path : asset('storage/' . $post->thumbnail_path) }}"
                            alt="{{ $post->title }}"
                            class="w-full h-full object-cover"
                        >
                    </div>
                @endif

                <div class="p-6 sm:p-10">
                    {{-- Meta --}}
                    <div class="flex flex-wrap items-center gap-3 text-sm text-gray-500 mb-5">
                        @if($post->published_at)
                            <span class="inline-flex items-center">
                                <svg class="w-4 h-4 mr-1.5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                {{ $post->published_at->translatedFormat('d F Y') }}
                            </span>
                        @endif
                        <span class="text-gray-300">•</span>
                        <span class="inline-flex items-center">
                            <svg class="w-4 h-4 mr-1.5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            {{ $post->user?->name ?? 'Admin Pondok' }}
                        </span>
                    </div>

                    {{-- Title --}}
                    <h1 class="font-heading font-bold text-2xl sm:text-3xl lg:text-4xl text-gray-900 leading-tight mb-6">
                        {{ $post->title }}
                    </h1>

                    {{-- Content --}}
                    <div class="prose prose-lg prose-primary max-w-none
                                prose-headings:font-heading prose-headings:text-gray-900
                                prose-p:text-gray-600 prose-p:leading-relaxed
                                prose-a:text-primary-600 prose-a:no-underline hover:prose-a:underline
                                prose-blockquote:border-primary-500 prose-blockquote:text-gray-700
                                prose-img:rounded-xl prose-img:shadow-md">
                        {!! $post->content !!}
                    </div>

                    {{-- Share + Back --}}
                    <div class="mt-10 pt-8 border-t border-gray-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <x-button href="{{ route('berita.index') }}" variant="ghost" size="sm">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            Kembali ke Daftar Berita
                        </x-button>

                        <a
                            href="https://wa.me/?text={{ urlencode($post->title . ' — ' . route('berita.show', $post->slug)) }}"
                            target="_blank" rel="noopener"
                            class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-semibold text-white bg-emerald-500 hover:bg-emerald-600 transition"
                            aria-label="Bagikan ke WhatsApp"
                        >
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                            </svg>
                            Bagikan ke WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            {{-- Recent Posts --}}
            @if($recentPosts->isNotEmpty())
                <div class="mt-16">
                    <h2 class="font-heading font-bold text-xl text-gray-900 mb-6">Berita Lainnya</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        @foreach($recentPosts as $recent)
                            <x-post-card :post="$recent" />
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </section>

@endsection
