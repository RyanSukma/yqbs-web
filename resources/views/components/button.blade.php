@props([
    'href'    => null,
    'variant' => 'primary',
    'size'    => 'md',
    'type'    => 'button',
])

@php
    $base = 'inline-flex items-center justify-center font-semibold rounded-xl transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 active:scale-95';

    $sizes = [
        'sm'  => 'px-4 py-2 text-xs gap-1.5',
        'lg'  => 'px-6 py-3.5 text-base gap-2',
        'md'  => 'px-5 py-2.5 text-sm gap-2',
    ];

    $variants = [
        'primary'   => 'bg-primary-600 text-white hover:bg-primary-700 shadow-md shadow-primary-200 focus:ring-primary-500',
        'secondary' => 'bg-secondary-400 text-slate-900 hover:bg-secondary-500 shadow-sm focus:ring-secondary-300',
        'outline'   => 'border-2 border-primary-600 text-primary-600 hover:bg-primary-600 hover:text-white focus:ring-primary-400',
        'ghost'     => 'text-primary-700 hover:bg-primary-50 focus:ring-primary-300',
        'white'     => 'bg-white text-primary-700 hover:bg-primary-50 shadow-sm focus:ring-primary-300',
    ];

    $classes = implode(' ', [$base, $sizes[$size] ?? $sizes['md'], $variants[$variant] ?? $variants['primary']]);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
