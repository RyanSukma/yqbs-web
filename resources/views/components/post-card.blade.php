@props([
    'post',
])

<article {{ $attributes->merge(['class' => 'group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-gray-100 hover:border-primary-200 transition-all duration-300 flex flex-col']) }}>
    <!-- Thumbnail Image -->
    <div class="relative aspect-video w-full overflow-hidden bg-primary-100">
        @if($post->thumbnail_path)
            <img src="{{ Str::startsWith($post->thumbnail_path, 'http') ? $post->thumbnail_path : asset('storage/' . $post->thumbnail_path) }}" 
                 alt="{{ $post->title }}" 
                 loading="lazy"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @else
            <!-- Elegant Fallback Graphic -->
            <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-primary-800 to-primary-950 text-white p-6 text-center">
                <svg class="w-10 h-10 text-secondary-400 mb-2 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                <span class="font-arabic text-sm text-secondary-300 opacity-90">يَنْبُوعُ الْقُرْآن</span>
            </div>
        @endif
        
        <!-- Date Badge -->
        @if($post->published_at)
            <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-md text-gray-800 text-xs font-semibold px-2.5 py-1 rounded-md shadow-sm">
                {{ $post->published_at->translatedFormat('d M Y') }}
            </span>
        @endif
    </div>

    <!-- Body -->
    <div class="p-6 flex-1 flex flex-col justify-between">
        <div>
            <h3 class="font-heading font-bold text-lg text-gray-900 group-hover:text-primary-700 transition leading-snug mb-2.5 line-clamp-2">
                <a href="{{ url('/berita/' . $post->slug) }}">
                    {{ $post->title }}
                </a>
            </h3>

            @if($post->excerpt)
                <p class="text-gray-600 text-sm leading-relaxed line-clamp-3 mb-4">
                    {{ $post->excerpt }}
                </p>
            @endif
        </div>

        <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
            <span class="inline-flex items-center">
                <svg class="w-3.5 h-3.5 mr-1 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                {{ $post->user?->name ?? 'Admin Pondok' }}
            </span>
            <a href="{{ url('/berita/' . $post->slug) }}" class="text-primary-600 font-semibold hover:text-primary-800 flex items-center">
                <span>Baca</span>
                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
    </div>
</article>
