@props([
    'subtitle' => null,
    'badge'    => null,
    'align'    => 'left',
])

@php
    $alignClass = $align === 'center' ? 'items-center text-center mx-auto' : 'items-start text-left';
@endphp

<div {{ $attributes->merge(['class' => "flex flex-col {$alignClass} max-w-3xl mb-8 space-y-2"]) }}>
    @if($badge || $subtitle)
        <span class="text-sm font-semibold text-primary-700">
            {{ $badge ?? $subtitle }}
        </span>
    @endif

    <h2 class="font-heading font-semibold text-2xl sm:text-3xl text-stone-900 leading-tight tracking-tight">
        {{ $slot }}
    </h2>
</div>
