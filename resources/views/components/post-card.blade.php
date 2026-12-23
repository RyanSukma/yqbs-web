@props(['post'])

<article {{ $attributes->merge(['class' => 'bg-white rounded-lg border border-stone-200 overflow-hidden hover:border-primary-700 transition-colors flex flex-col']) }}>
    <div class="relative aspect-video overflow-hidden bg-stone-100" x-data="{ imgError: false }">
        @if($post->thumbnail_path)
            <img x-show="!imgError"
                 x-on:error="imgError = true"
                 src="{{ Str::startsWith($post->thumbnail_path, 'http') ? $post->thumbnail_path : asset('storage/' . $post->thumbnail_path) }}"
                 alt="{{ $post->title }}"
                 width="1200"
                 height="675"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover">
            <div x-cloak x-show="imgError" class="w-full h-full flex items-center justify-center bg-stone-100 px-4 text-center">
                <span class="text-xs font-medium text-stone-600">Gambar sampul berita tidak dapat dimuat.</span>
            </div>
        @else
            <div class="w-full h-full flex flex-col items-center justify-center bg-primary-900 px-4 text-center">
                <span class="font-heading font-semibold text-sm text-secondary-300 tracking-tight">Warta Ma'had</span>
                <span class="text-xs text-stone-300 mt-1">Yanbu'ul Quran 1 Pati</span>
            </div>
        @endif
        @if($post->published_at)
            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-xs font-semibold bg-white text-stone-900 border border-stone-200">
                {{ $post->published_at->translatedFormat('d M Y') }}
            </span>
        @endif
    </div>

    <div class="p-6 flex-1 flex flex-col">
        <h3 class="font-heading font-semibold text-base text-stone-900 leading-snug mb-2 line-clamp-2">
            <a href="{{ url('/berita/' . $post->slug) }}" class="hover:text-primary-800 transition-colors">{{ $post->title }}</a>
        </h3>

        @if($post->excerpt)
            <p class="text-sm text-stone-700 leading-relaxed line-clamp-3 mb-5 flex-1">{{ $post->excerpt }}</p>
        @endif

        <div class="flex items-center justify-between gap-3 pt-4 border-t border-stone-200 text-xs text-stone-600">
            <span class="font-medium truncate">
                {{ $post->user?->name ?? "Sekretariat Ma'had" }}
            </span>
            <a href="{{ url('/berita/' . $post->slug) }}"
               class="min-h-10 shrink-0 inline-flex items-center font-semibold text-primary-700 hover:text-primary-900 underline underline-offset-4 transition-colors">
                Baca berita<span class="sr-only">: {{ $post->title }}</span>
            </a>
        </div>
    </div>
</article>
