@props([
    'href'    => null,
    'variant' => 'primary',
    'size'    => 'md',
    'type'    => 'button',
])

@php
    $base = 'inline-flex items-center justify-center font-semibold rounded-lg transition-colors duration-150 gap-2';

    $sizes = [
        'sm' => 'min-h-11 px-4 py-2 text-xs',
        'md' => 'min-h-11 px-5 py-2.5 text-sm',
        'lg' => 'min-h-12 px-6 py-3 text-base',
    ];

    $variants = [
        'primary'   => 'bg-primary-700 text-white hover:bg-primary-800 active:bg-primary-900',
        'secondary' => 'bg-secondary-400 text-primary-950 hover:bg-secondary-300 active:bg-secondary-500',
        'outline'   => 'border border-primary-700 text-primary-700 bg-white hover:bg-primary-50 active:bg-primary-100',
        'ghost'     => 'text-primary-800 hover:bg-primary-50 active:bg-primary-100',
        'white'     => 'bg-white text-primary-800 border border-stone-300 hover:bg-stone-50 active:bg-stone-100',
    ];

    $classes = implode(' ', [$base, $sizes[$size] ?? $sizes['md'], $variants[$variant] ?? $variants['primary']]);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
