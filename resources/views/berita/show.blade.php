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

    <div class="surface-dark bg-primary-950 border-b border-primary-900 text-white py-10 lg:py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Berita', 'url' => route('berita.index')], ['label' => $post->title]]" />
        </div>
    </div>

    <section class="py-12 lg:py-16 bg-[#FAF9F5]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <article class="bg-white rounded-lg border border-stone-200 overflow-hidden">

                @if($post->thumbnail_path)
                    <div class="aspect-video bg-stone-100 overflow-hidden" x-data="{ imgError: false }">
                        <img
                            x-show="!imgError"
                            x-on:error="imgError = true"
                            src="{{ Str::startsWith($post->thumbnail_path, 'http') ? $post->thumbnail_path : asset('storage/' . $post->thumbnail_path) }}"
                            alt="{{ $post->title }}"
                            width="1200"
                            height="675"
                            class="w-full h-full object-cover"
                        >
                        <div x-cloak x-show="imgError" class="w-full h-full flex items-center justify-center p-6 text-center bg-stone-100">
                            <span class="text-sm font-medium text-stone-600">Gambar sampul berita tidak dapat dimuat.</span>
                        </div>
                    </div>
                @endif

                <div class="p-6 sm:p-10">
                    <div class="flex flex-wrap items-center gap-3 text-sm text-stone-600 mb-4">
                        @if($post->published_at)
                            <span class="font-medium">{{ $post->published_at->translatedFormat('d F Y') }}</span>
                        @endif
                        <span aria-hidden="true" class="text-stone-400">&bull;</span>
                        <span>{{ $post->user?->name ?? 'Admin Pondok' }}</span>
                    </div>

                    <h1 class="font-heading font-semibold text-2xl sm:text-3xl lg:text-4xl text-stone-900 leading-tight tracking-tight mb-6">
                        {{ $post->title }}
                    </h1>

                    <div class="prose-content text-base max-w-none">
                        {!! $post->content !!}
                    </div>

                    <div class="mt-10 pt-6 border-t border-stone-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <x-button href="{{ route('berita.index') }}" variant="outline" size="sm">
                            Kembali ke Daftar Berita
                        </x-button>

                        <a
                            href="https://wa.me/?text={{ urlencode($post->title . ': ' . route('berita.show', $post->slug)) }}"
                            target="_blank" rel="noopener"
                            class="min-h-11 px-4 inline-flex items-center rounded-lg text-sm font-semibold text-white bg-primary-700 hover:bg-primary-800 transition-colors"
                            aria-label="Bagikan berita ke WhatsApp"
                        >
                            Bagikan ke WhatsApp
                        </a>
                    </div>
                </div>
            </article>

            @if($recentPosts->isNotEmpty())
                <div class="mt-14">
                    <h2 class="font-heading font-semibold text-xl text-stone-900 mb-6">Berita lainnya</h2>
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
