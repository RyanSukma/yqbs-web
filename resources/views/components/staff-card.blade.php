@props([
    'staff',
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-lg border border-stone-200 p-6 text-left flex flex-col gap-4']) }}>
    <div class="flex items-center gap-4">
        <div class="w-16 h-16 rounded-lg overflow-hidden bg-primary-800 shrink-0 border border-stone-200" x-data="{ imgError: false }">
            @if($staff->photo_path)
                <img x-show="!imgError"
                     x-on:error="imgError = true"
                     src="{{ Str::startsWith($staff->photo_path, 'http') ? $staff->photo_path : asset('storage/' . $staff->photo_path) }}"
                     alt="{{ $staff->name }}"
                     width="160"
                     height="160"
                     loading="lazy"
                     decoding="async"
                     class="w-full h-full object-cover">
                <div x-cloak x-show="imgError" class="w-full h-full flex items-center justify-center bg-primary-800 text-secondary-300 font-heading font-semibold text-lg">
                    {{ Str::upper(Str::substr($staff->name, 0, 2)) }}
                </div>
            @else
                <div class="w-full h-full flex items-center justify-center bg-primary-800 text-secondary-300 font-heading font-semibold text-lg">
                    {{ Str::upper(Str::substr($staff->name, 0, 2)) }}
                </div>
            @endif
        </div>
        <div class="min-w-0">
            <span class="inline-block px-2 py-0.5 rounded-md text-xs font-semibold bg-primary-50 text-primary-800 border border-primary-200 mb-1">
                {{ ucfirst($staff->group) }}
            </span>
            <h3 class="font-heading font-semibold text-base text-stone-900 leading-snug">
                {{ $staff->name }}
            </h3>
        </div>
    </div>

    <p class="text-sm font-medium text-primary-700">
        {{ $staff->position }}
    </p>

    @if($staff->bio)
        <p class="text-stone-600 text-sm leading-relaxed">
            {{ $staff->bio }}
        </p>
    @endif
</div>
