@extends('layouts.app')

@section('title', '404: Halaman Tidak Ditemukan')

@section('content')
    <section class="py-16 lg:py-24 bg-[#FAF9F5]">
        <div class="max-w-lg mx-auto px-4 sm:px-6 text-center space-y-6">
            <p class="font-heading font-semibold text-7xl sm:text-8xl leading-none text-primary-800/25 select-none">
                404
            </p>
            <div class="space-y-3">
                <p class="font-arabic text-2xl text-primary-800 leading-relaxed" dir="rtl">إِنَّا لِلَّهِ وَإِنَّا إِلَيْهِ رَاجِعُونَ</p>
                <h1 class="font-heading font-semibold text-2xl sm:text-3xl text-stone-900 tracking-tight">
                    Halaman Tidak Ditemukan
                </h1>
                <p class="text-stone-700 leading-relaxed">
                    Halaman yang Anda cari tidak tersedia atau telah dipindahkan. Silakan kembali ke beranda atau hubungi sekretariat pondok.
                </p>
            </div>
            <div class="flex flex-wrap justify-center gap-3 pt-2">
                <x-button href="{{ route('home') }}" variant="primary">
                    Kembali ke Beranda
                </x-button>
                <x-button href="{{ route('kontak.index') }}" variant="outline">
                    Hubungi Sekretariat
                </x-button>
            </div>
        </div>
    </section>
@endsection
