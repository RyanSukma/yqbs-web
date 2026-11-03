@props([
    'program',
])

<div {{ $attributes->merge(['class' => 'group bg-white rounded-2xl p-6 sm:p-8 shadow-sm hover:shadow-xl border border-gray-100 hover:border-primary-300 transition-all duration-300 flex flex-col justify-between']) }}>
    <div>
        <div class="flex items-center justify-between mb-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider
                {{ $program->type === 'tahfidz' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : '' }}
                {{ $program->type === 'kurikulum' ? 'bg-blue-50 text-blue-700 border border-blue-200' : '' }}
                {{ $program->type === 'ekstrakurikuler' ? 'bg-amber-50 text-amber-700 border border-amber-200' : '' }}">
                {{ ucfirst($program->type) }}
            </span>
            @if($program->is_featured)
                <span class="inline-flex items-center text-xs text-secondary-500 font-semibold" title="Program Unggulan">
                    <svg class="w-4 h-4 text-secondary-400 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    Unggulan
                </span>
            @endif
        </div>

        <h3 class="font-heading font-bold text-xl text-gray-900 group-hover:text-primary-700 transition leading-snug mb-3">
            <a href="{{ url('/akademik/' . $program->type) }}">
                {{ $program->title }}
            </a>
        </h3>

        <p class="text-gray-600 text-sm leading-relaxed mb-6 line-clamp-3">
            {{ $program->summary }}
        </p>
    </div>

    <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
        <a href="{{ url('/akademik/' . $program->type) }}" 
           class="inline-flex items-center text-sm font-semibold text-primary-600 hover:text-primary-800 group-hover:translate-x-1 transition duration-200">
            <span>Pelajari Selengkapnya</span>
            <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </a>
    </div>
</div>
