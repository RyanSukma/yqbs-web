@extends('layouts.app')

<x-meta-tags
    title="Kontak & Lokasi"
    description="Alamat, nomor WhatsApp, email, dan peta lokasi Pondok Pesantren Yanbu'ul Quran 1 Pati"
/>

@section('content')

    @php
        $mapsUrl = filled($settings['maps_link'] ?? null)
            ? $settings['maps_link']
            : (filled($settings['google_maps_url'] ?? null)
                ? $settings['google_maps_url']
                : 'https://www.google.com/maps/search/Pati+Jawa+Tengah');

        $rawMapsEmbed = filled($settings['maps_embed_url'] ?? null)
            ? trim($settings['maps_embed_url'])
            : (filled($settings['google_maps_embed'] ?? null)
                ? trim($settings['google_maps_embed'])
                : null);

        $mapsEmbedSrc = null;
        if ($rawMapsEmbed) {
            if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $rawMapsEmbed, $matches)) {
                $candidateUrl = $matches[1];
            } else {
                $candidateUrl = $rawMapsEmbed;
            }

            if (\Illuminate\Support\Str::startsWith($candidateUrl, ['https://www.google.com/maps', 'https://maps.google.com/'])) {
                $mapsEmbedSrc = $candidateUrl;
            }
        }

        if (! $mapsEmbedSrc) {
            $mapsEmbedSrc = 'https://www.google.com/maps?q=' . urlencode($settings['address'] ?? 'Pati, Jawa Tengah') . '&output=embed';
        }

        $waNumber = $settings['whatsapp_number'] ?? '6281234567890';
        $isExampleWa = $waNumber === '6281234567890';
    @endphp

    <div class="surface-dark bg-primary-950 border-b border-primary-900 text-white py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Kontak & Lokasi']]" class="mb-4" />
            <h1 class="font-heading font-semibold text-3xl sm:text-4xl text-white leading-tight tracking-tight">
                Kontak &amp; Lokasi
            </h1>
            <p class="mt-3 text-stone-300 text-base sm:text-lg max-w-2xl">
                Hubungi sekretariat atau kunjungi kompleks pondok secara langsung.
            </p>
        </div>
    </div>

    <section class="py-12 lg:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">

                <div class="lg:col-span-5 space-y-8">
                    <div>
                        <h2 class="font-heading font-semibold text-2xl text-stone-900 mb-6">Informasi kontak</h2>

                        <ul class="divide-y divide-stone-200 border border-stone-200 rounded-lg bg-[#FAF9F5]">
                            <li class="p-5 space-y-2">
                                <p class="text-xs font-semibold text-stone-600">Alamat sekretariat</p>
                                <p class="text-stone-900 font-medium leading-relaxed text-sm sm:text-base">
                                    {{ $settings['address'] ?? 'Jl. Raya Pati - Tayu, Pati, Jawa Tengah 59111' }}
                                </p>
                                <a href="{{ $mapsUrl }}" target="_blank" rel="noopener"
                                   class="min-h-10 inline-flex items-center text-sm font-semibold text-primary-700 hover:text-primary-900 underline underline-offset-4">
                                    Buka di Google Maps
                                </a>
                            </li>

                            <li class="p-5 space-y-3">
                                <p class="text-xs font-semibold text-stone-600">WhatsApp sekretariat</p>
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-stone-900 font-medium text-sm sm:text-base">+{{ $waNumber }}</p>
                                    @if($isExampleWa)
                                        <span class="inline-block px-2 py-0.5 rounded-md text-xs font-semibold bg-secondary-50 text-secondary-800 border border-secondary-700/30">
                                            [Contoh Nomor WA]
                                        </span>
                                    @endif
                                </div>
                                <a
                                    href="https://wa.me/{{ $waNumber }}?text={{ urlencode($settings['whatsapp_default_message'] ?? "Assalamu'alaikum, saya ingin bertanya mengenai pondok pesantren.") }}"
                                    target="_blank" rel="noopener"
                                    class="min-h-11 px-4 inline-flex items-center rounded-lg text-sm font-semibold text-white bg-primary-700 hover:bg-primary-800 transition-colors"
                                >
                                    Chat via WhatsApp
                                </a>
                            </li>

                            <li class="p-5 space-y-1.5">
                                <p class="text-xs font-semibold text-stone-600">Email resmi</p>
                                <a href="mailto:{{ $settings['email'] ?? 'info@yqbs.sch.id' }}"
                                   class="min-h-10 inline-flex items-center text-stone-900 font-medium hover:text-primary-800 underline underline-offset-4 text-sm sm:text-base">
                                    {{ $settings['email'] ?? 'info@yqbs.sch.id' }}
                                </a>
                            </li>
                        </ul>
                    </div>

                    @if(!empty($settings['instagram']) || !empty($settings['youtube']) || !empty($settings['facebook']))
                        <div>
                            <h2 class="font-heading font-semibold text-lg text-stone-900 mb-3">Media sosial</h2>
                            <div class="flex items-center gap-2.5">
                                @if(!empty($settings['instagram']))
                                    <a href="{{ $settings['instagram'] }}" target="_blank" rel="noopener"
                                       class="w-11 h-11 rounded-lg bg-[#FAF9F5] border border-stone-300 text-stone-800 hover:border-primary-700 hover:text-primary-800 flex items-center justify-center transition-colors"
                                       aria-label="Instagram Yanbu'ul Quran 1 Pati">
                                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                        </svg>
                                    </a>
                                @endif
                                @if(!empty($settings['youtube']))
                                    <a href="{{ $settings['youtube'] }}" target="_blank" rel="noopener"
                                       class="w-11 h-11 rounded-lg bg-[#FAF9F5] border border-stone-300 text-stone-800 hover:border-primary-700 hover:text-primary-800 flex items-center justify-center transition-colors"
                                       aria-label="YouTube Yanbu'ul Quran 1 Pati">
                                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                        </svg>
                                    </a>
                                @endif
                                @if(!empty($settings['facebook']))
                                    <a href="{{ $settings['facebook'] }}" target="_blank" rel="noopener"
                                       class="w-11 h-11 rounded-lg bg-[#FAF9F5] border border-stone-300 text-stone-800 hover:border-primary-700 hover:text-primary-800 flex items-center justify-center transition-colors"
                                       aria-label="Facebook Yanbu'ul Quran 1 Pati">
                                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-7">
                    <h2 class="font-heading font-semibold text-2xl text-stone-900 mb-6">Lokasi pondok</h2>
                    <div class="relative rounded-lg overflow-hidden border border-stone-300 aspect-video bg-stone-100">
                        <div class="absolute inset-0 flex items-center justify-center p-4 text-center">
                            <span class="text-sm text-stone-600">Memuat peta lokasi...</span>
                        </div>
                        <iframe
                            src="{{ $mapsEmbedSrc }}"
                            width="800"
                            height="450"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Peta Lokasi {{ $settings['school_name'] ?? 'Yanbu\'ul Quran 1 Pati' }}"
                            class="relative z-10 w-full h-full"
                        ></iframe>
                    </div>

                    <p class="mt-3 text-sm text-stone-700">
                        Mengalami kesulitan menemukan lokasi?
                        <a href="{{ $mapsUrl }}"
                           target="_blank" rel="noopener"
                           class="text-primary-700 font-semibold underline underline-offset-4 hover:text-primary-900">
                            Buka di Google Maps
                        </a>
                    </p>
                </div>

            </div>
        </div>
    </section>

    <section class="bg-[#FAF9F5] border-t border-stone-200 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5">
            <div class="space-y-1">
                <h2 class="font-heading font-semibold text-xl text-stone-900">Siap berkunjung ke pondok?</h2>
                <p class="text-stone-700 text-sm">Konfirmasi jadwal kunjungan terlebih dahulu bersama sekretariat.</p>
            </div>
            <a
                href="https://wa.me/{{ $waNumber }}?text={{ urlencode("Assalamu'alaikum, saya ingin berkunjung ke pondok pesantren. Mohon konfirmasi jadwal yang tersedia.") }}"
                target="_blank" rel="noopener"
                class="min-h-11 px-6 shrink-0 inline-flex items-center justify-center rounded-lg font-semibold text-sm text-white bg-primary-700 hover:bg-primary-800 transition-colors"
            >
                Atur Jadwal Kunjungan
            </a>
        </div>
    </section>

@endsection
