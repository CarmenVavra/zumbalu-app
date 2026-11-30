@props(['size' => 'md', 'markOnly' => false])
@php
    [$box, $font] = match ($size) {
        'sm' => [32, 22],
        'lg' => [72, 44],
        default => [44, 28],
    };
    $pad = (int) round($box * 0.24);
    $gap = (int) round($box * 0.07);
    $radius = (int) round($box * 0.3);
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center']) }} style="gap: {{ (int) round($box * 0.26) }}px">
    <span class="flex shrink-0 items-end justify-center bg-orange shadow-[0_6px_14px_-6px_rgba(255,101,47,0.55)]"
          style="width: {{ $box }}px; height: {{ $box }}px; padding: {{ $pad }}px; gap: {{ $gap }}px; border-radius: {{ $radius }}px"
          aria-hidden="true">
        <span class="block h-[45%] w-[24%] rounded-full bg-surface"></span>
        <span class="block h-full w-[24%] rounded-full bg-yellow"></span>
        <span class="block h-[70%] w-[24%] rounded-full bg-surface"></span>
    </span>
    @if ($markOnly)
        <span class="sr-only">Zumbalu</span>
    @else
        <span class="font-extrabold leading-none tracking-[-0.035em] text-text" style="font-size: {{ $font }}px">Zumba<span class="text-orange">lu</span></span>
    @endif
</span>
