@extends('layouts.app')

<x-meta-tags
    title="Berita & Pengumuman"
    description="Berita terbaru, pengumuman, dan informasi kegiatan Pondok Pesantren Yanbu'ul Quran 1 Pati"
/>

@section('content')

    <div class="surface-dark bg-primary-950 border-b border-primary-900 text-white py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Berita & Pengumuman']]" class="mb-4" />
            <h1 class="font-heading font-semibold text-3xl sm:text-4xl text-white leading-tight tracking-tight">
                Berita &amp; Pengumuman
            </h1>
            <p class="mt-3 text-stone-300 text-base sm:text-lg max-w-2xl">
                Kabar terbaru seputar kegiatan dan pengumuman resmi pondok pesantren.
            </p>
        </div>
    </div>

    <section class="py-12 lg:py-20 bg-[#FAF9F5]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if($posts->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($posts as $post)
                        <x-post-card :post="$post" />
                    @endforeach
                </div>

                @if($posts->hasPages())
                    <div class="mt-10 flex justify-center">
                        {{ $posts->links() }}
                    </div>
                @endif

            @else
                <div class="rounded-lg border border-stone-200 bg-white p-8 text-center space-y-3 max-w-xl mx-auto">
                    <h2 class="font-heading font-semibold text-lg text-stone-900">Belum ada berita yang dipublikasikan</h2>
                    <p class="text-sm text-stone-700 leading-relaxed">
                        Arsip berita masih kosong atau belum ditayangkan oleh editor pondok. Hubungi sekretariat untuk pengumuman terbaru.
                    </p>
                    <div class="flex flex-wrap justify-center gap-3 pt-1">
                        <x-button href="{{ route('kontak.index') }}" variant="primary" size="sm">Hubungi Sekretariat</x-button>
                        <x-button href="{{ route('home') }}" variant="outline" size="sm">Kembali ke Beranda</x-button>
                    </div>
                </div>
            @endif

        </div>
    </section>

@endsection
