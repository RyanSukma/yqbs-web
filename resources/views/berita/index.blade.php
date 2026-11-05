@extends('layouts.app')

<x-meta-tags
    title="Berita & Pengumuman"
    description="Berita terbaru, pengumuman, dan informasi kegiatan Pondok Pesantren Yanbu'ul Quran 1 Pati"
/>

@section('content')

    {{-- Page Header --}}
    <div class="bg-gradient-to-br from-primary-900 via-primary-800 to-primary-950 text-white py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Berita & Pengumuman']]"
                          class="text-gray-400 mb-4 [&_a]:text-gray-300 [&_a:hover]:text-white [&_svg]:text-gray-500" />
            <h1 class="font-heading font-bold text-3xl sm:text-4xl lg:text-5xl text-white leading-tight">
                Berita &amp; Pengumuman
            </h1>
            <p class="mt-3 text-gray-300 text-base sm:text-lg">
                Kabar terbaru seputar kegiatan dan informasi pondok pesantren.
            </p>
        </div>
    </div>

    {{-- Post Grid --}}
    <section class="py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if($posts->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($posts as $post)
                        <x-post-card :post="$post" />
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($posts->hasPages())
                    <div class="mt-12 flex justify-center">
                        {{ $posts->links() }}
                    </div>
                @endif

            @else
                <div class="text-center py-20">
                    <svg class="mx-auto w-20 h-20 text-gray-200 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                    </svg>
                    <p class="text-gray-400 text-lg font-medium">Belum ada berita yang dipublikasikan.</p>
                    <x-button href="{{ route('home') }}" variant="outline" size="sm" class="mt-6">Kembali ke Beranda</x-button>
                </div>
            @endif

        </div>
    </section>

@endsection
