@props([
    'id',
    'open' => false,
    'variant' => 'dialog', // dialog | sheet | drawer
    'closeUrl' => null,
])
@php
    $panel = match ($variant) {
        'sheet' => 'inset-x-0 bottom-0 max-h-[94dvh] rounded-t-[28px] bg-bg border-t border-line safe-bottom animate-[sheet-up_250ms_ease-out]
                    md:inset-x-auto md:bottom-auto md:left-1/2 md:top-1/2 md:w-[560px] md:max-h-[90dvh] md:-translate-x-1/2 md:-translate-y-1/2 md:rounded-[28px] md:border md:pb-7 md:animate-none',
        'drawer' => 'inset-x-0 bottom-0 max-h-[94dvh] rounded-t-[28px] bg-bg border-t border-line safe-bottom animate-[sheet-up_250ms_ease-out]
                    md:inset-y-0 md:left-auto md:right-0 md:bottom-0 md:max-h-none md:w-[480px] md:rounded-none md:rounded-l-[28px] md:border-t-0 md:border-l md:pb-8 md:animate-[drawer-in_250ms_ease-out]',
        default => 'left-1/2 top-1/2 w-[calc(100%-32px)] max-w-[400px] -translate-x-1/2 -translate-y-1/2 rounded-[28px] bg-surface border border-line',
    };
@endphp
<div x-data="dialog(@js($id), @js((bool) $open))"
     x-on:open-dialog.window="show($event.detail)"
     @if ($closeUrl) data-close-url="{{ $closeUrl }}" @endif>
    <div x-show="open" x-cloak class="fixed inset-0 z-50" x-on:keydown.escape.prevent.stop="close()">
        <div class="absolute inset-0 bg-black/65" x-on:click="close()" aria-hidden="true"></div>
        <div role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title"
             x-trap.inert.noscroll="open"
             {{ $attributes->merge(['class' => "absolute overflow-y-auto shadow-[var(--shadow-dialog)] $panel"]) }}>
            @if ($variant !== 'dialog')
                <div class="mx-auto mt-2.5 h-1.5 w-10 rounded-full bg-field md:hidden" aria-hidden="true"></div>
            @endif
            {{ $slot }}
        </div>
    </div>
</div>
