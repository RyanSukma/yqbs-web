@extends('layouts.app')

<x-meta-tags
    title="Visi & Misi"
    :description="$page?->title ?? 'Visi, misi, dan tujuan pendidikan Pondok Pesantren Yanbu\'ul Quran 1 Pati'"
/>

@section('content')

    {{-- Page Header --}}
    <div class="bg-gradient-to-br from-primary-900 via-primary-800 to-primary-950 text-white py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Profil', 'url' => null], ['label' => 'Visi & Misi']]"
                          class="text-gray-400 mb-4 [&_a]:text-gray-300 [&_a:hover]:text-white [&_svg]:text-gray-500" />
            <h1 class="font-heading font-bold text-3xl sm:text-4xl lg:text-5xl text-white leading-tight">
                {{ $page?->title ?? 'Visi, Misi & Tujuan Lembaga' }}
            </h1>
        </div>
    </div>

    {{-- Content --}}
    <section class="py-16 lg:py-24">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            @if($page && $page->content)
                <div class="prose prose-lg prose-primary max-w-none
                            prose-headings:font-heading prose-headings:text-gray-900
                            prose-p:text-gray-600 prose-p:leading-relaxed
                            prose-li:text-gray-600
                            [&_.p-6]:not-prose [&_blockquote]:border-primary-500">
                    {!! $page->content !!}
                </div>
            @else
                <p class="text-gray-500">Konten sedang dipersiapkan. Silakan kunjungi kembali.</p>
            @endif

            {{-- Navigation to other profile sections --}}
            <div class="mt-16 pt-8 border-t border-gray-200">
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest mb-4">Halaman Profil Lainnya</p>
                <div class="flex flex-wrap gap-3">
                    <x-button href="{{ route('profil.show', 'sejarah') }}" variant="outline" size="sm">Sejarah Pondok</x-button>
                    <x-button href="{{ route('profil.show', 'kepengurusan') }}" variant="outline" size="sm">Struktur Pengurus</x-button>
                    <x-button href="{{ route('profil.show', 'fasilitas') }}" variant="outline" size="sm">Fasilitas Pondok</x-button>
                </div>
            </div>

        </div>
    </section>

@endsection
