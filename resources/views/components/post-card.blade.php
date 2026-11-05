@props(['post'])

<article {{ $attributes->merge(['class' => 'group bg-white rounded-xl border border-stone-200/90 overflow-hidden hover:border-primary-700/60 transition-colors shadow-sm flex flex-col']) }}>
    {{-- Thumbnail --}}
    <div class="relative aspect-video overflow-hidden bg-stone-100">
        @if($post->thumbnail_path)
            <img src="{{ Str::startsWith($post->thumbnail_path, 'http') ? $post->thumbnail_path : asset('storage/' . $post->thumbnail_path) }}"
                 alt="{{ $post->title }}"
                 loading="lazy"
                 class="w-full h-full object-cover group-hover:scale-102 transition-transform duration-300">
        @else
            <div class="w-full h-full flex flex-col items-center justify-center bg-primary-900">
                <svg class="w-10 h-10 text-white/30" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
            </div>
        @endif
        @if($post->published_at)
            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-[11px] font-semibold bg-white/95 text-stone-800 border border-stone-200 shadow-xs">
                {{ $post->published_at->translatedFormat('d M Y') }}
            </span>
        @endif
    </div>

    {{-- Body --}}
    <div class="p-6 flex-1 flex flex-col">
        <h3 class="font-heading font-bold text-base text-stone-900 group-hover:text-primary-800 transition-colors leading-snug mb-2 line-clamp-2">
            <a href="{{ url('/berita/' . $post->slug) }}">{{ $post->title }}</a>
        </h3>

        @if($post->excerpt)
            <p class="text-sm text-stone-600 leading-relaxed line-clamp-2 mb-5 flex-1">{{ $post->excerpt }}</p>
        @endif

        <div class="flex items-center justify-between pt-4 border-t border-stone-100 text-xs text-stone-400">
            <span class="flex items-center gap-1.5 text-stone-500 font-medium">
                <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                {{ $post->user?->name ?? 'Sekretariat Ma\'had' }}
            </span>
            <a href="{{ url('/berita/' . $post->slug) }}"
               class="font-semibold text-primary-800 hover:text-primary-950 flex items-center gap-1 transition-colors">
                Baca Selengkapnya
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</article>
