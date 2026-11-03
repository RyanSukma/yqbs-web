@props([
    'items' => [], // array of ['label' => '...', 'url' => '...']
])

<nav aria-label="Breadcrumb" {{ $attributes->merge(['class' => 'py-3 text-sm']) }}>
    <ol class="inline-flex items-center space-x-1 md:space-x-2">
        <li class="inline-flex items-center">
            <a href="{{ url('/') }}" class="inline-flex items-center text-gray-500 hover:text-primary-700 font-medium">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Beranda
            </a>
        </li>
        @foreach($items as $item)
            <li class="flex items-center">
                <svg class="w-4 h-4 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                @if(!$loop->last && !empty($item['url']))
                    <a href="{{ $item['url'] }}" class="text-gray-500 hover:text-primary-700 font-medium">
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="text-primary-700 font-semibold" aria-current="page">
                        {{ $item['label'] }}
                    </span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
