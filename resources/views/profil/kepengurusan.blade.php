@extends('layouts.app')

<x-meta-tags
    title="Struktur Kepengurusan"
    description="Daftar pengasuh, pengurus, dan pengajar Pondok Pesantren Yanbu'ul Quran 1 Pati"
/>

@section('content')

    <div class="surface-dark bg-primary-950 border-b border-primary-900 text-white py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Profil', 'url' => null], ['label' => 'Struktur Kepengurusan']]" class="mb-4" />
            <h1 class="font-heading font-semibold text-3xl sm:text-4xl text-white leading-tight tracking-tight">
                Pengasuh, Pengurus &amp; Dewan Asatidz
            </h1>
            <p class="mt-3 text-stone-300 text-base sm:text-lg max-w-2xl">
                Para pembimbing yang mendampingi hafalan, kajian kitab, dan kehidupan asrama santri.
            </p>
        </div>
    </div>

    <section class="py-12 lg:py-20 bg-[#FAF9F5]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">

            @php
                $groupLabels = [
                    'pengasuh' => ['label' => 'Pengasuh Pondok', 'subtitle' => 'Pemimpin & pembina utama'],
                    'pengurus' => ['label' => 'Pengurus Harian', 'subtitle' => 'Koordinator operasional pondok'],
                    'pengajar' => ['label' => 'Dewan Asatidz', 'subtitle' => "Pengajar Al-Qur'an & kitab salaf"],
                ];
            @endphp

            @forelse($staffByGroup as $group => $members)
                <div>
                    <x-section-heading
                        :subtitle="$groupLabels[$group]['subtitle'] ?? ucfirst($group)"
                        align="left">
                        {{ $groupLabels[$group]['label'] ?? ucfirst($group) }}
                    </x-section-heading>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        @foreach($members as $staff)
                            <x-staff-card :staff="$staff" />
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="rounded-lg border border-stone-200 bg-white p-8 text-center space-y-3 max-w-xl mx-auto">
                    <h2 class="font-heading font-semibold text-lg text-stone-900">Data pengurus belum tersedia</h2>
                    <p class="text-sm text-stone-700 leading-relaxed">
                        Daftar pengasuh, pengurus, dan dewan asatidz belum ditambahkan melalui panel Admin. Hubungi sekretariat untuk informasi struktur resmi.
                    </p>
                    <x-button href="{{ route('kontak.index') }}" variant="outline" size="sm">Hubungi Sekretariat</x-button>
                </div>
            @endforelse

        </div>
    </section>

    <div class="bg-white border-t border-stone-200 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold text-stone-700 mb-3">Halaman profil lainnya</p>
            <div class="flex flex-wrap gap-3">
                <x-button href="{{ route('profil.show', 'sejarah') }}" variant="outline" size="sm">Sejarah Pondok</x-button>
                <x-button href="{{ route('profil.show', 'visi-misi') }}" variant="outline" size="sm">Visi &amp; Misi</x-button>
                <x-button href="{{ route('profil.show', 'fasilitas') }}" variant="outline" size="sm">Fasilitas Pondok</x-button>
            </div>
        </div>
    </div>

@endsection
