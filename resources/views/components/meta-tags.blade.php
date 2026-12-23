@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'url' => null,
])

@php
    $finalTitle = $title ? "{$title} | " . ($settings['school_name'] ?? "Yanbu'ul Quran 1 Pati") : ($settings['school_name'] ?? "Yanbu'ul Quran 1 Pati");
    $finalDescription = $description ?? ($settings['hero_subtitle'] ?? "Pondok Pesantren Tahfidz Al-Qur'an Yanbu'ul Quran 1 Pati Jawa Tengah");
    $finalUrl = $url ?? url()->current();

    $heroImageSetting = $settings['hero_image'] ?? null;
    $heroImage = null;
    if (filled($heroImageSetting)) {
        $heroPath = ltrim($heroImageSetting, '/');
        if (\Illuminate\Support\Str::startsWith($heroImageSetting, ['http://', 'https://'])) {
            $heroImage = $heroImageSetting;
        } elseif (\Illuminate\Support\Str::startsWith($heroPath, 'images/')) {
            $heroImage = asset($heroPath);
        } else {
            $heroImage = asset('storage/' . $heroPath);
        }
    }

    $finalImage = $image ?: ($heroImage ?? asset('images/og-default.jpg'));
@endphp

@section('title', $finalTitle)
@section('meta_description', $finalDescription)

@section('og')
    <!-- Open Graph / WhatsApp / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $finalUrl }}">
    <meta property="og:title" content="{{ $finalTitle }}">
    <meta property="og:description" content="{{ $finalDescription }}">
    <meta property="og:image" content="{{ $finalImage }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $settings['school_name'] ?? "Yanbu'ul Quran 1 Pati" }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ $finalUrl }}">
    <meta name="twitter:title" content="{{ $finalTitle }}">
    <meta name="twitter:description" content="{{ $finalDescription }}">
    <meta name="twitter:image" content="{{ $finalImage }}">

    <!-- Canonical URL -->
    <link rel="canonical" href="{{ $finalUrl }}">
@endsection
