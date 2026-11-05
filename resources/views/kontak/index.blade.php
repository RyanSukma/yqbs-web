@extends('layouts.app')

<x-meta-tags
    title="Kontak & Lokasi"
    description="Alamat, nomor WhatsApp, email, dan peta lokasi Pondok Pesantren Yanbu'ul Quran 1 Pati"
/>

@section('content')

    {{-- Page Header --}}
    <div class="bg-gradient-to-br from-primary-900 via-primary-800 to-primary-950 text-white py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-breadcrumb :items="[['label' => 'Kontak & Lokasi']]"
                          class="text-gray-400 mb-4 [&_a]:text-gray-300 [&_a:hover]:text-white [&_svg]:text-gray-500" />
            <h1 class="font-heading font-bold text-3xl sm:text-4xl lg:text-5xl text-white leading-tight">
                Kontak &amp; Lokasi
            </h1>
            <p class="mt-3 text-gray-300 text-base sm:text-lg max-w-2xl">
                Hubungi kami atau kunjungi pondok secara langsung.
            </p>
        </div>
    </div>

    {{-- Content --}}
    <section class="py-16 lg:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-12 lg:gap-16">

                {{-- Left: Contact Info --}}
                <div class="lg:col-span-2 space-y-8">

                    <div>
                        <h2 class="font-heading font-bold text-2xl text-gray-900 mb-6">Informasi Kontak</h2>

                        <ul class="space-y-5">
                            {{-- Address --}}
                            <li class="flex items-start space-x-4">
                                <div class="w-11 h-11 rounded-xl bg-primary-100 text-primary-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-1">Alamat</p>
                                    <p class="text-gray-700 font-medium leading-relaxed">
                                        {{ $settings['address'] ?? 'Jl. Raya Pati - Tayu, Pati, Jawa Tengah 59111' }}
                                    </p>
                                    @php
                                        $mapsUrl = $settings['google_maps_url'] ?? 'https://www.google.com/maps/search/Pati+Jawa+Tengah';
                                    @endphp
                                    <a href="{{ $mapsUrl }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center mt-2 text-sm font-semibold text-primary-600 hover:text-primary-800">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                        </svg>
                                        Buka di Google Maps
                                    </a>
                                </div>
                            </li>

                            {{-- WhatsApp --}}
                            <li class="flex items-start space-x-4">
                                <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-1">WhatsApp</p>
                                    <p class="text-gray-700 font-medium">+{{ $settings['whatsapp_number'] ?? '6281234567890' }}</p>
                                    <a
                                        href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281234567890' }}?text={{ urlencode($settings['whatsapp_default_message'] ?? 'Assalamu\'alaikum, saya ingin bertanya mengenai pondok pesantren.') }}"
                                        target="_blank" rel="noopener"
                                        class="inline-flex items-center mt-2 px-4 py-2 rounded-lg text-sm font-semibold text-white bg-emerald-500 hover:bg-emerald-600 transition"
                                    >
                                        Chat Sekarang
                                    </a>
                                </div>
                            </li>

                            {{-- Email --}}
                            <li class="flex items-start space-x-4">
                                <div class="w-11 h-11 rounded-xl bg-primary-100 text-primary-700 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-1">Email</p>
                                    <a href="mailto:{{ $settings['email'] ?? 'info@yqbs.sch.id' }}"
                                       class="text-gray-700 font-medium hover:text-primary-600 transition">
                                        {{ $settings['email'] ?? 'info@yqbs.sch.id' }}
                                    </a>
                                </div>
                            </li>
                        </ul>
                    </div>

                    {{-- Social Media --}}
                    @if(!empty($settings['instagram']) || !empty($settings['youtube']) || !empty($settings['facebook']))
                        <div>
                            <h3 class="font-heading font-semibold text-lg text-gray-900 mb-4">Media Sosial</h3>
                            <div class="flex items-center space-x-3">
                                @if(!empty($settings['instagram']))
                                    <a href="{{ $settings['instagram'] }}" target="_blank" rel="noopener"
                                       class="w-11 h-11 rounded-xl bg-pink-50 text-pink-600 hover:bg-pink-100 flex items-center justify-center transition"
                                       aria-label="Instagram">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                        </svg>
                                    </a>
                                @endif
                                @if(!empty($settings['youtube']))
                                    <a href="{{ $settings['youtube'] }}" target="_blank" rel="noopener"
                                       class="w-11 h-11 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition"
                                       aria-label="YouTube">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                        </svg>
                                    </a>
                                @endif
                                @if(!empty($settings['facebook']))
                                    <a href="{{ $settings['facebook'] }}" target="_blank" rel="noopener"
                                       class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition"
                                       aria-label="Facebook">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                </div>

                {{-- Right: Google Maps Embed --}}
                <div class="lg:col-span-3">
                    <h2 class="font-heading font-bold text-2xl text-gray-900 mb-6">Lokasi Pondok</h2>
                    <div class="rounded-2xl overflow-hidden shadow-md border border-gray-200 aspect-video bg-gray-100">
                        @php
                            $mapsEmbed = $settings['google_maps_embed'] ?? null;
                        @endphp

                        @if($mapsEmbed)
                            {!! $mapsEmbed !!}
                        @else
                            {{-- Fallback: search embed by address --}}
                            <iframe
                                src="https://www.google.com/maps?q={{ urlencode($settings['address'] ?? 'Pati, Jawa Tengah') }}&output=embed"
                                width="100%"
                                height="100%"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Peta Lokasi {{ $settings['school_name'] ?? 'Yanbu\'ul Quran 1 Pati' }}"
                            ></iframe>
                        @endif
                    </div>

                    <p class="mt-3 text-sm text-gray-500">
                        Mengalami kesulitan menemukan lokasi?
                        <a href="{{ $settings['google_maps_url'] ?? 'https://www.google.com/maps/search/Pati+Jawa+Tengah' }}"
                           target="_blank" rel="noopener"
                           class="text-primary-600 font-semibold hover:underline">
                            Buka di Google Maps
                        </a>
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- CTA Strip --}}
    <section class="bg-primary-50 border-t border-primary-100 py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-6">
            <div>
                <p class="font-heading font-bold text-xl text-gray-900">Siap Berkunjung ke Pondok?</p>
                <p class="text-gray-600 text-sm mt-1">Hubungi kami terlebih dahulu untuk jadwal kunjungan.</p>
            </div>
            <a
                href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281234567890' }}?text={{ urlencode('Assalamu\'alaikum, saya ingin berkunjung ke pondok pesantren. Mohon konfirmasi jadwal yang tersedia.') }}"
                target="_blank" rel="noopener"
                class="whitespace-nowrap inline-flex items-center px-6 py-3 rounded-xl font-semibold text-sm text-white bg-primary-600 hover:bg-primary-700 shadow-md transition shrink-0"
            >
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                </svg>
                Atur Jadwal Kunjungan
            </a>
        </div>
    </section>

@endsection
