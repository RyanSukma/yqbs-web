@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan — 404')

@section('content')
    <section class="flex-1 flex items-center justify-center py-20 bg-gray-50">
        <div class="max-w-lg mx-auto px-4 sm:px-6 text-center space-y-6">
            <div class="font-heading font-extrabold text-[120px] leading-none text-primary-100 select-none">
                404
            </div>
            <div class="-mt-6 space-y-3">
                <p class="font-arabic text-2xl text-primary-700 leading-relaxed" dir="rtl">إِنَّا لِلَّهِ وَإِنَّا إِلَيْهِ رَاجِعُونَ</p>
                <h1 class="font-heading font-bold text-2xl sm:text-3xl text-gray-900">
                    Halaman Tidak Ditemukan
                </h1>
                <p class="text-gray-500 leading-relaxed">
                    Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.
                    Silakan kembali ke beranda atau gunakan navigasi di atas.
                </p>
            </div>
            <div class="flex flex-wrap justify-center gap-3 pt-2">
                <x-button href="{{ route('home') }}" variant="primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Kembali ke Beranda
                </x-button>
                <x-button href="{{ route('kontak.index') }}" variant="outline">
                    Hubungi Kami
                </x-button>
            </div>
        </div>
    </section>
@endsection
