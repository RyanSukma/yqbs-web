@props([
    'subtitle' => null,
    'badge'    => null,
    'align'    => 'center',
])

@php
    $alignClass = $align === 'left' ? 'items-start text-left' : 'items-center text-center mx-auto';
@endphp

<div {{ $attributes->merge(['class' => "flex flex-col {$alignClass} max-w-3xl mb-12 space-y-3"]) }}>
    @if($badge || $subtitle)
        <span class="text-xs font-bold uppercase tracking-widest text-primary-600">
            {{ $badge ?? $subtitle }}
        </span>
    @endif

    <h2 class="font-heading font-bold text-3xl sm:text-4xl text-slate-900 leading-tight">
        {{ $slot }}
    </h2>
</div>
