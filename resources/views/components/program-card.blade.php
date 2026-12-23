@props(['program'])

<div {{ $attributes->merge(['class' => 'bg-white rounded-lg border border-stone-200 p-6 hover:border-primary-700 transition-colors flex flex-col']) }}>
    <div class="flex items-center justify-between gap-2 mb-4">
        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold
            {{ $program->type === 'tahfidz'         ? 'bg-primary-50 text-primary-800 border border-primary-200' : '' }}
            {{ $program->type === 'kurikulum'       ? 'bg-secondary-50 text-secondary-800 border border-secondary-700/30' : '' }}
            {{ $program->type === 'ekstrakurikuler' ? 'bg-stone-100 text-stone-800 border border-stone-300' : '' }}">
            {{ ucfirst($program->type) }}
        </span>
        @if($program->is_featured)
            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-secondary-50 text-secondary-800 border border-secondary-700/30">
                Unggulan
            </span>
        @endif
    </div>

    <h3 class="font-heading font-semibold text-lg text-stone-900 leading-snug mb-2">
        <a href="{{ url('/akademik/' . $program->type) }}" class="hover:text-primary-800 transition-colors">{{ $program->title }}</a>
    </h3>

    <p class="text-sm text-stone-700 leading-relaxed mb-5 flex-1">
        {{ $program->summary }}
    </p>

    <a href="{{ url('/akademik/' . $program->type) }}"
       class="min-h-11 inline-flex items-center text-sm font-semibold text-primary-700 hover:text-primary-900 underline underline-offset-4 transition-colors">
        Lihat kurikulum {{ ucfirst($program->type) }}<span class="sr-only">: {{ $program->title }}</span>
    </a>
</div>
