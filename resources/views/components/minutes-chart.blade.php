@props(['sessions', 'bestId' => null])
@php
    /** @var \Illuminate\Support\Collection<int, \App\Models\WorkoutSession> $sessions */
    $values = $sessions->map(fn ($s) => $s->activeMinutes());
    $maxValue = max(5, (int) $values->max());
    $step = $maxValue > 40 ? 20 : ($maxValue > 20 ? 10 : 5);
    $top = (int) (ceil(($maxValue + 1) / $step) * $step);
    $ticks = range(0, $top, $step);
    $lastIndex = $sessions->count() - 1;
@endphp
<div {{ $attributes }}>
    <div class="relative flex h-[230px] gap-2 pl-7" role="img"
         aria-label="Balkendiagramm: aktive Minuten der letzten {{ $sessions->count() }} Sessions">
        {{-- Grid lines --}}
        @foreach ($ticks as $tick)
            <div class="pointer-events-none absolute inset-x-0 flex items-center gap-2" style="bottom: {{ round($tick / $top * 200 + 28, 1) }}px" aria-hidden="true">
                <span class="tabular w-5 text-right text-[12.5px] text-muted">{{ $tick }}</span>
                <span class="h-px flex-1 bg-line-soft"></span>
            </div>
        @endforeach
        {{-- Bars --}}
        @foreach ($sessions as $i => $session)
            @php
                $minutes = $values[$i];
                $isLatest = $i === $lastIndex;
                $isBest = $session->id === $bestId;
                $color = $isLatest ? 'bg-orange' : ($isBest ? 'bg-yellow' : 'bg-green');
                $labelColor = $isLatest ? 'text-orange-text' : 'text-yellow';
            @endphp
            <div class="relative z-10 flex min-w-0 flex-1 flex-col items-center justify-end" aria-hidden="true">
                <div class="flex h-[200px] w-full flex-col justify-end">
                    @if ($isLatest || $isBest)
                        <span class="tabular mb-1 text-center text-[13px] font-extrabold {{ $labelColor }}">{{ $minutes }}</span>
                    @endif
                    <div class="mx-auto w-full max-w-[44px] rounded-t-lg {{ $color }}" style="height: {{ max(2, $minutes / $top * 100) }}%"></div>
                </div>
                <span class="tabular mt-2 h-5 text-[12.5px] {{ $isLatest ? 'font-extrabold text-orange-text' : 'text-muted' }}">{{ $session->ended_at?->format('j') }}</span>
            </div>
        @endforeach
    </div>
    <table class="sr-only">
        <caption>Aktive Minuten pro Session</caption>
        <thead><tr><th scope="col">Datum</th><th scope="col">Minuten</th></tr></thead>
        <tbody>
            @foreach ($sessions as $i => $session)
                <tr><td>{{ $session->ended_at?->format('d.m.Y') }}</td><td>{{ $values[$i] }}</td></tr>
            @endforeach
        </tbody>
    </table>
</div>
