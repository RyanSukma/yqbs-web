@props([
    'items' => [],
])

<nav aria-label="Breadcrumb" {{ $attributes->merge(['class' => 'text-xs']) }}>
    <ol class="inline-flex items-center flex-wrap gap-1.5">
        <li class="inline-flex items-center">
            <a href="{{ url('/') }}" class="min-h-9 py-1 inline-flex items-center gap-1.5 text-stone-300 hover:text-white transition-colors font-medium">
                <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Beranda
            </a>
        </li>
        @foreach($items as $item)
            <li class="inline-flex items-center gap-1.5">
                <svg aria-hidden="true" class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
                @if(!$loop->last && !empty($item['url']))
                    <a href="{{ $item['url'] }}" class="min-h-9 py-1 inline-flex items-center text-stone-300 hover:text-white transition-colors font-medium">{{ $item['label'] }}</a>
                @else
                    <span class="text-white font-semibold" aria-current="page">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
