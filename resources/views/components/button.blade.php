@props([
    'href' => null,
    'variant' => 'primary', // 'primary', 'secondary', 'outline', 'ghost'
    'size' => 'md', // 'sm', 'md', 'lg'
    'type' => 'button',
])

@php
    $baseClasses = 'inline-flex items-center justify-center font-semibold rounded-xl transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 transform active:scale-95';

    $sizeClasses = match($size) {
        'sm' => 'px-3.5 py-2 text-xs',
        'lg' => 'px-6 py-3.5 text-base',
        default => 'px-5 py-2.5 text-sm',
    };

    $variantClasses = match($variant) {
        'secondary' => 'bg-secondary-400 hover:bg-secondary-500 text-gray-900 shadow-sm focus:ring-secondary-300',
        'outline' => 'border-2 border-primary-600 text-primary-600 hover:bg-primary-600 hover:text-white focus:ring-primary-400',
        'ghost' => 'text-primary-700 hover:bg-primary-50 focus:ring-primary-300',
        default => 'bg-primary-600 hover:bg-primary-700 text-white shadow-md hover:shadow-lg focus:ring-primary-500',
    };

    $classes = "{$baseClasses} {$sizeClasses} {$variantClasses}";
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
