@extends('layouts.app')

<x-meta-tags
    title="Visi & Misi"
    :description="$page?->title ?? 'Visi, misi, dan tujuan pendidikan Pondok Pesantren Yanbu\'ul Quran 1 Pati'"
/>

@section('content')

    <div class="surface-dark bg-primary-950 border-b border-primary-900 text-white py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Profil', 'url' => null], ['label' => 'Visi & Misi']]" class="mb-4" />
            <h1 class="font-heading font-semibold text-3xl sm:text-4xl text-white leading-tight tracking-tight">
                {{ $page?->title ?? 'Visi, Misi & Tujuan Lembaga' }}
            </h1>
        </div>
    </div>

    <section class="py-12 lg:py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            @if($page && $page->content)
                <div class="prose-content text-base max-w-none">
                    {!! $page->content !!}
                </div>
            @else
                <div class="rounded-lg border border-stone-200 bg-[#FAF9F5] p-6 space-y-3">
                    <h2 class="font-heading font-semibold text-lg text-stone-900">Konten visi dan misi belum dipublikasikan</h2>
                    <p class="text-sm text-stone-700 leading-relaxed">
                        Halaman ini sedang disusun oleh pengurus pondok. Silakan hubungi sekretariat untuk dokumen profil resmi.
                    </p>
                    <x-button href="{{ route('kontak.index') }}" variant="outline" size="sm">Hubungi Sekretariat</x-button>
                </div>
            @endif

            <div class="mt-12 pt-8 border-t border-stone-200">
                <p class="text-sm font-semibold text-stone-700 mb-3">Halaman profil lainnya</p>
                <div class="flex flex-wrap gap-3">
                    <x-button href="{{ route('profil.show', 'sejarah') }}" variant="outline" size="sm">Sejarah Pondok</x-button>
                    <x-button href="{{ route('profil.show', 'kepengurusan') }}" variant="outline" size="sm">Struktur Pengurus</x-button>
                    <x-button href="{{ route('profil.show', 'fasilitas') }}" variant="outline" size="sm">Fasilitas Pondok</x-button>
                </div>
            </div>

        </div>
    </section>

@endsection
