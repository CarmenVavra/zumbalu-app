@props(['difficulty'])
@php
    /** @var \App\Enums\Difficulty $difficulty */
    $classes = match ($difficulty->tone()) {
        'green' => 'bg-green-tint text-green-text',
        'yellow' => 'bg-yellow-tint text-yellow',
        default => 'bg-orange-tint text-orange-text',
    };
@endphp
<span {{ $attributes->merge(['class' => "inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-[12.5px] font-extrabold $classes"]) }}>
    <span class="flex gap-[3px]" aria-hidden="true">
        @for ($i = 1; $i <= 3; $i++)
            <span class="block size-[6px] rounded-full {{ $i <= $difficulty->dots() ? 'bg-current' : 'bg-current opacity-30' }}"></span>
        @endfor
    </span>
    <span><span class="sr-only">Schwierigkeit: </span>{{ $difficulty->shortLabel() }}</span>
</span>
