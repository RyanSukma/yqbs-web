@extends('layouts.app')

<x-meta-tags
    title="Struktur Kepengurusan"
    description="Daftar pengasuh, pengurus, dan pengajar Pondok Pesantren Yanbu'ul Quran 1 Pati"
/>

@section('content')

    {{-- Page Header --}}
    <div class="bg-gradient-to-br from-primary-900 via-primary-800 to-primary-950 text-white py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Profil', 'url' => null], ['label' => 'Struktur Kepengurusan']]"
                          class="text-gray-400 mb-4 [&_a]:text-gray-300 [&_a:hover]:text-white [&_svg]:text-gray-500" />
            <h1 class="font-heading font-bold text-3xl sm:text-4xl lg:text-5xl text-white leading-tight">
                Pengasuh, Pengurus &amp; Dewan Asatidz
            </h1>
            <p class="mt-3 text-gray-300 text-base sm:text-lg max-w-2xl">
                Mengenal para pembimbing dan pembina yang dengan ikhlas mengabdikan diri untuk mendidik para santri.
            </p>
        </div>
    </div>

    {{-- Staff Groups --}}
    <section class="py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">

            @php
                $groupLabels = [
                    'pengasuh' => ['label' => 'Pengasuh Pondok', 'subtitle' => 'Pemimpin & Pembina Utama'],
                    'pengurus' => ['label' => 'Pengurus Harian', 'subtitle' => 'Koordinator Operasional Pondok'],
                    'pengajar' => ['label' => 'Dewan Asatidz', 'subtitle' => 'Pengajar Al-Qur\'an & Kitab'],
                ];
            @endphp

            @forelse($staffByGroup as $group => $members)
                <div>
                    <x-section-heading
                        :subtitle="$groupLabels[$group]['subtitle'] ?? ucfirst($group)"
                        align="left">
                        {{ $groupLabels[$group]['label'] ?? ucfirst($group) }}
                    </x-section-heading>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5 sm:gap-6">
                        @foreach($members as $staff)
                            <x-staff-card :staff="$staff" />
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="text-center py-16">
                    <svg class="mx-auto w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <p class="text-gray-500 text-lg">Data pengurus sedang dipersiapkan.</p>
                </div>
            @endforelse

        </div>
    </section>

    {{-- Navigation to other profile sections --}}
    <div class="bg-gray-50 border-t border-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest mb-4">Halaman Profil Lainnya</p>
            <div class="flex flex-wrap gap-3">
                <x-button href="{{ route('profil.show', 'sejarah') }}" variant="outline" size="sm">Sejarah Pondok</x-button>
                <x-button href="{{ route('profil.show', 'visi-misi') }}" variant="outline" size="sm">Visi &amp; Misi</x-button>
                <x-button href="{{ route('profil.show', 'fasilitas') }}" variant="outline" size="sm">Fasilitas Pondok</x-button>
            </div>
        </div>
    </div>

@endsection
