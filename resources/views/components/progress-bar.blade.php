@props(['value' => 0, 'max' => 100, 'tone' => 'yellow', 'label' => null, 'height' => 'h-2.5'])
@php
    $percent = $max > 0 ? max(0, min(100, round($value / $max * 100))) : 0;
    $fill = match ($tone) {
        'green' => 'bg-green',
        'orange' => 'bg-orange',
        'muted' => 'bg-field-strong',
        default => 'bg-yellow',
    };
@endphp
<div {{ $attributes->merge(['class' => "w-full overflow-hidden rounded-full bg-surface-2 $height"]) }}
     role="progressbar" aria-valuemin="0" aria-valuemax="{{ $max }}" aria-valuenow="{{ min($value, $max) }}"
     @if ($label) aria-label="{{ $label }}" @endif>
    <div class="h-full rounded-full {{ $fill }}" style="width: {{ $percent }}%"></div>
</div>
