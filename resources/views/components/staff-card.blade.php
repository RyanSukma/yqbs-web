@props([
    'staff',
])

<div {{ $attributes->merge(['class' => 'group bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl border border-gray-100 hover:border-primary-200 transition-all duration-300 text-center flex flex-col items-center']) }}>
    <!-- Photo Avatar -->
    <div class="relative w-28 h-28 mb-5">
        <div class="w-full h-full rounded-2xl overflow-hidden bg-primary-100 ring-4 ring-primary-50 group-hover:ring-primary-200 transition">
            @if($staff->photo_path)
                <img src="{{ Str::startsWith($staff->photo_path, 'http') ? $staff->photo_path : asset('storage/' . $staff->photo_path) }}" 
                     alt="{{ $staff->name }}" 
                     loading="lazy"
                     class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center bg-primary-700 text-secondary-400 font-heading font-bold text-2xl">
                    {{ Str::upper(Str::substr($staff->name, 0, 2)) }}
                </div>
            @endif
        </div>
        <span class="absolute -bottom-2 left-1/2 -translate-x-1/2 inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-secondary-400 text-gray-900 shadow-sm">
            {{ $staff->group }}
        </span>
    </div>

    <!-- Info -->
    <h3 class="font-heading font-bold text-base text-gray-900 group-hover:text-primary-700 transition leading-snug mb-1">
        {{ $staff->name }}
    </h3>
    <p class="text-xs font-semibold text-primary-600 mb-3">
        {{ $staff->position }}
    </p>

    @if($staff->bio)
        <p class="text-gray-500 text-xs leading-relaxed line-clamp-3">
            {{ $staff->bio }}
        </p>
    @endif
</div>
