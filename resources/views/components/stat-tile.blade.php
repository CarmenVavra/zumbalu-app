@props(['label', 'value', 'unit' => null, 'sub' => null, 'tone' => 'text'])
@php
    $valueColor = match ($tone) {
        'green' => 'text-green-text',
        'yellow' => 'text-yellow',
        'orange' => 'text-orange-text',
        default => 'text-text',
    };
@endphp
<div {{ $attributes->merge(['class' => 'card px-4 py-3.5']) }}>
    <p class="text-[13px] font-bold text-muted">{{ $label }}</p>
    <p class="tabular mt-1 text-[26px] font-extrabold leading-none tracking-[-0.02em] {{ $valueColor }}">
        {{ $value }}@if ($unit)<span class="ml-0.5 text-[16px] font-extrabold">{{ $unit }}</span>@endif
    </p>
    @if ($sub)
        <p class="mt-1.5 text-[13px] text-muted">{{ $sub }}</p>
    @endif
</div>
