@props(['name', 'size' => 24, 'stroke' => 2])
{{-- Simple 24px stroke icon set (decorative by default). --}}
<svg {{ $attributes->merge(['class' => 'shrink-0', 'aria-hidden' => 'true', 'focusable' => 'false']) }}
     width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24"
     @if (in_array($name, ['pause', 'stop', 'play', 'spark']))
         fill="currentColor" stroke="{{ in_array($name, ['play', 'spark']) ? 'currentColor' : 'none' }}" stroke-width="{{ $name === 'play' ? 2 : 1.5 }}" stroke-linejoin="round"
     @else
         fill="none" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round"
     @endif
>
    @switch($name)
        @case('heute')
            <circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3.5" fill="currentColor" stroke="none"/>
            @break
        @case('timer')
            <circle cx="12" cy="12" r="9"/><line x1="12" y1="12" x2="12" y2="6.5"/><line x1="12" y1="12" x2="15.5" y2="14"/>
            @break
        @case('dvd')
            <circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2.8"/>
            @break
        @case('chart')
            <rect x="4" y="13" width="4" height="7" rx="1.4"/><rect x="10" y="9" width="4" height="11" rx="1.4"/><rect x="16" y="4" width="4" height="16" rx="1.4"/>
            @break
        @case('plus')
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            @break
        @case('minus')
            <line x1="5" y1="12" x2="19" y2="12"/>
            @break
        @case('close')
            <line x1="6" y1="6" x2="18" y2="18"/><line x1="18" y1="6" x2="6" y2="18"/>
            @break
        @case('check')
            <polyline points="5,12.5 10,17.5 19,7.5"/>
            @break
        @case('chevR')
            <polyline points="9,5 16,12 9,19"/>
            @break
        @case('chevL')
            <polyline points="15,5 8,12 15,19"/>
            @break
        @case('chevD')
            <polyline points="5,9 12,16 19,9"/>
            @break
        @case('search')
            <circle cx="11" cy="11" r="6.5"/><line x1="16" y1="16" x2="20" y2="20"/>
            @break
        @case('pause')
            <rect x="6" y="5" width="4.2" height="14" rx="1.4"/><rect x="13.8" y="5" width="4.2" height="14" rx="1.4"/>
            @break
        @case('play')
            <polygon points="7,5 19,12 7,19"/>
            @break
        @case('stop')
            <rect x="6" y="6" width="12" height="12" rx="2.6"/>
            @break
        @case('eye')
            <path d="M2 12s3.6-6.5 10-6.5S22 12 22 12s-3.6 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>
            @break
        @case('eyeoff')
            <path d="M2 12s3.6-6.5 10-6.5S22 12 22 12s-3.6 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><line x1="4" y1="20" x2="20" y2="4"/>
            @break
        @case('mail')
            <rect x="3" y="5" width="18" height="14" rx="3"/><polyline points="4,7.5 12,13 20,7.5"/>
            @break
        @case('lock')
            <rect x="5" y="11" width="14" height="9" rx="2.6"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>
            @break
        @case('gift')
            <rect x="4" y="11" width="16" height="9" rx="2"/><rect x="3" y="7.5" width="18" height="3.5" rx="1.2"/><line x1="12" y1="7.5" x2="12" y2="20"/><path d="M12 7.5c-1-3-5-3.2-5-1.4S10 7.5 12 7.5zM12 7.5c1-3 5-3.2 5-1.4S14 7.5 12 7.5z"/>
            @break
        @case('spark')
            <polygon points="12,3 14.6,9.4 21,12 14.6,14.6 12,21 9.4,14.6 3,12 9.4,9.4"/>
            @break
        @case('logout')
            <path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/><polyline points="10,8 6,12 10,16"/><line x1="6" y1="12" x2="16" y2="12"/>
            @break
        @case('pencil')
            <path d="M4 20h4L19 9a2.8 2.8 0 0 0-4-4L4 16v4z"/>
            @break
        @case('trash')
            <polyline points="4,7 20,7"/><path d="M9 7V4.5h6V7"/><path d="M6 7l1 13h10l1-13"/>
            @break
    @endswitch
</svg>
