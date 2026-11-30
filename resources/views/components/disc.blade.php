@props(['difficulty' => null, 'size' => 48])
@php
    /** @var \App\Enums\Difficulty|null $difficulty */
    $color = match ($difficulty?->tone()) {
        'green' => 'bg-green',
        'yellow' => 'bg-yellow',
        'orange' => 'bg-orange',
        default => 'bg-field-strong',
    };
@endphp
{{-- Disc glyph: colored circle, inset ring and center hole (decorative). --}}
<span {{ $attributes->merge(['class' => "relative grid shrink-0 place-items-center rounded-full $color"]) }}
      style="width: {{ $size }}px; height: {{ $size }}px" aria-hidden="true">
    <span class="absolute rounded-full border-[3px] border-black/15" style="inset: {{ (int) round($size * 0.12) }}px"></span>
    <span class="block rounded-full bg-bg" style="width: {{ (int) round($size * 0.3) }}px; height: {{ (int) round($size * 0.3) }}px"></span>
</span>
