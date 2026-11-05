@props(['program'])

<div {{ $attributes->merge(['class' => 'group bg-white rounded-xl border border-stone-200/90 p-7 hover:border-primary-700/60 transition-colors shadow-sm flex flex-col']) }}>
    <div class="flex items-start justify-between mb-4">
        <span class="inline-flex items-center px-2.5 py-1 rounded text-[11px] font-bold uppercase tracking-wider
            {{ $program->type === 'tahfidz'         ? 'bg-primary-50 text-primary-800 border border-primary-200/60'    : '' }}
            {{ $program->type === 'kurikulum'       ? 'bg-secondary-50 text-secondary-800 border border-secondary-200/60' : '' }}
            {{ $program->type === 'ekstrakurikuler' ? 'bg-stone-100 text-stone-700 border border-stone-200'     : '' }}">
            {{ ucfirst($program->type) }}
        </span>
        @if($program->is_featured)
            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-secondary-700">
                <svg class="w-3.5 h-3.5 text-secondary-500" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                Unggulan
            </span>
        @endif
    </div>

    <h3 class="font-heading font-bold text-lg text-stone-900 group-hover:text-primary-800 transition-colors leading-snug mb-3">
        <a href="{{ url('/akademik/' . $program->type) }}">{{ $program->title }}</a>
    </h3>

    <p class="text-sm text-stone-600 leading-relaxed mb-6 flex-1">
        {{ $program->summary }}
    </p>

    <a href="{{ url('/akademik/' . $program->type) }}"
       class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-primary-800 hover:text-primary-950 transition-colors">
        Pelajari Selengkapnya
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
        </svg>
    </a>
</div>
