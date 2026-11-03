@props([
    'subtitle' => null,
    'badge' => null,
    'align' => 'center', // 'center' or 'left'
])

@php
    $alignmentClasses = $align === 'center' 
        ? 'text-center mx-auto items-center' 
        : 'text-left items-start';
@endphp

<div {{ $attributes->merge(['class' => "flex flex-col {$alignmentClasses} max-w-3xl mb-12"]) }}>
    @if($badge)
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider bg-primary-100 text-primary-800 mb-3">
            {{ $badge }}
        </span>
    @elseif($subtitle)
        <span class="text-xs font-bold text-secondary-500 uppercase tracking-widest mb-2">
            {{ $subtitle }}
        </span>
    @endif

    <h2 class="font-heading font-bold text-2xl sm:text-3xl lg:text-4xl text-gray-900 leading-tight">
        {{ $slot }}
    </h2>

    <div class="mt-4 flex items-center {{ $align === 'center' ? 'justify-center' : 'justify-start' }} space-x-2">
        <span class="w-12 h-1 bg-primary-600 rounded-full"></span>
        <span class="w-2.5 h-1 bg-secondary-400 rounded-full"></span>
    </div>
</div>
