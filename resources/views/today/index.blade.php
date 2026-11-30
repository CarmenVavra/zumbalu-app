<x-layouts.app title="Heute">
    @php
        /** @var \App\Support\WorkoutSuggestion $suggestion */
        $video = $suggestion->video;
        $duration = $suggestion->duration;
    @endphp

    {{-- Greeting + mood check-in --}}
    <div class="flex flex-col gap-5 xl:flex-row xl:items-end xl:justify-between">
        <div>
            <p class="text-[14px] font-bold text-muted">{{ now()->locale('de')->isoFormat('dddd, D. MMMM') }}</p>
            @if ($isReturning)
                <h1 class="h1 mt-1">Schön, dass du wieder da bist, {{ $user->firstName() }}</h1>
                <p class="mt-2 text-[16px] text-text-2">Kein Stress – wir starten ganz entspannt. Jede Minute zählt.</p>
            @else
                <h1 class="h1 mt-1">Hallo {{ $user->firstName() }}</h1>
                <p class="mt-2 text-[16px] text-text-2">Schön, dass du da bist – lass uns Schwung holen!</p>
            @endif
        </div>

        <form method="GET" action="{{ route('today') }}" class="xl:w-[560px]">
            <fieldset>
                <legend class="sr-only">Wie fühlst du dich heute?</legend>
                <div class="grid grid-cols-3 gap-2.5 md:gap-3">
                    @foreach ($moods as $option)
                        @php $selected = $option === $mood; @endphp
                        <button type="submit" name="mood" value="{{ $option->value }}" aria-pressed="{{ $selected ? 'true' : 'false' }}"
                                class="flex min-h-14 flex-col items-start gap-1.5 rounded-[18px] border px-3 py-2.5 text-left text-[14px] font-extrabold leading-tight transition-colors md:flex-row md:items-center md:gap-2.5 md:px-4 md:text-[15px]
                                       {{ $selected ? 'border-orange bg-orange-tint text-orange-text' : 'border-line bg-surface text-text hover:border-field-strong' }}">
                            <x-energy-bars :bars="$option->bars()" :active="$selected" />
                            <span>{{ $option->label() }}</span>
                        </button>
                    @endforeach
                </div>
            </fieldset>
        </form>
    </div>

    @if ($openSession)
        <div class="mt-5 flex flex-col gap-3 rounded-[22px] border border-orange/50 bg-orange-tint p-4 md:flex-row md:items-center md:justify-between">
            <p class="text-[15px] font-bold">
                Deine Session „{{ $openSession->displayTitle() }}“ ist noch {{ $openSession->status === \App\Enums\SessionStatus::Paused ? 'pausiert' : 'aktiv' }}.
            </p>
            <a href="{{ route('timer') }}" class="btn-primary min-h-12 shrink-0">Zum Timer</a>
        </div>
    @endif

    <div class="mt-5 grid items-start gap-4 md:grid-cols-[1.45fr_1fr] xl:grid-cols-[1.4fr_1fr] xl:gap-6">
        {{-- Recommendation hero --}}
        <section class="card p-5 md:p-6" aria-labelledby="suggestion-title">
            @if ($video)
                <div class="flex items-start justify-between gap-3">
                    <p class="eyebrow text-orange-text">Dein Vorschlag für heute</p>
                    <x-badge :difficulty="$video->difficulty" />
                </div>
                <div class="mt-3 flex items-center gap-4">
                    <x-disc :difficulty="$video->difficulty" :size="60" />
                    <div class="min-w-0">
                        <h2 id="suggestion-title" class="text-[23px] font-extrabold leading-tight tracking-[-0.02em] md:text-[25px]">{{ $video->title }}</h2>
                        <p class="mt-0.5 text-[15px] text-text-2">
                            {{ $video->dvd_label }}@if ($video->estimated_minutes) · Länge {{ $video->estimated_minutes }} Min.@endif
                        </p>
                    </div>
                </div>
                @if ($video->notes)
                    <p class="mt-3 text-[15px] italic text-text-2">Notiz: „{{ $video->notes }}“</p>
                @endif
            @else
                <p class="eyebrow text-orange-text">Dein Vorschlag für heute</p>
                <h2 id="suggestion-title" class="mt-2 text-[23px] font-extrabold">Freies Training</h2>
                <p class="mt-1 text-[15px] text-text-2">Leg dein erstes Video an – eine DVD, ein Track, fertig. Bis dahin kannst du einfach frei tanzen.</p>
            @endif

            {{-- Target box --}}
            @php
                $last = $duration->lastMinutes;
                $scale = max($duration->targetMinutes, $last ?? 0, 1);
            @endphp
            <div class="mt-4 grid grid-cols-[auto_1fr] items-center gap-5 rounded-[20px] bg-bg p-4">
                <div>
                    <p class="text-[14px] font-bold text-text-2">Vorschlag</p>
                    <p class="tabular text-[44px] font-extrabold leading-none tracking-[-0.03em] text-orange">
                        {{ $duration->targetMinutes }}<span class="ml-1 text-[20px]">Min.</span>
                    </p>
                    @if ($last !== null)
                        <p class="mt-1 text-[14px] text-text-2">letztes Mal: {{ $last }} Min.</p>
                    @endif
                </div>
                <div class="space-y-3">
                    @if ($last !== null)
                        <div>
                            <p class="mb-1 text-[13px] font-bold text-text-2">Letztes Mal</p>
                            <x-progress-bar :value="$last" :max="$scale" tone="muted" label="Letztes Mal: {{ $last }} Minuten" />
                        </div>
                    @endif
                    <div>
                        <p class="mb-1 text-[13px] font-bold text-orange-text">Heute</p>
                        <x-progress-bar :value="$duration->targetMinutes" :max="$scale" tone="orange" label="Vorschlag heute: {{ $duration->targetMinutes }} Minuten" />
                    </div>
                </div>
            </div>

            <h3 class="mt-4 text-[14px] font-bold text-text-2">Warum dieser Vorschlag?</h3>
            <ul class="mt-2 space-y-2">
                @foreach ($suggestion->reasons as $reason)
                    <li class="flex items-start gap-2.5 text-[15px]">
                        <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-green-tint text-green-text">
                            <x-icon name="check" :size="13" :stroke="3" />
                        </span>
                        <span>{{ $reason }}</span>
                    </li>
                @endforeach
            </ul>

            {{-- CTAs --}}
            <div class="mt-5 grid grid-cols-[1.25fr_1fr] gap-3">
                <form method="POST" action="{{ route('sessions.store') }}">
                    @csrf
                    <input type="hidden" name="dvd_video_id" value="{{ $video?->id }}">
                    <input type="hidden" name="target_minutes" value="{{ $duration->targetMinutes }}">
                    <input type="hidden" name="mood_before" value="{{ $mood->value }}">
                    <button type="submit" class="btn-primary w-full text-[17px]" @disabled($openSession)>
                        <x-icon name="play" :size="18" /> Timer starten
                    </button>
                </form>
                <form method="POST" action="{{ route('sessions.store') }}">
                    @csrf
                    <input type="hidden" name="dvd_video_id" value="{{ $video?->id }}">
                    <input type="hidden" name="target_minutes" value="{{ $quickStartMinutes }}">
                    <input type="hidden" name="mood_before" value="{{ $mood->value }}">
                    <button type="submit" class="btn-soft w-full leading-tight" @disabled($openSession)>{{ $quickStartMinutes }}-Minuten-Einstieg</button>
                </form>
            </div>
            <div class="mt-3 grid grid-cols-2 gap-3">
                @if ($suggestion->hasAlternatives())
                    <a href="{{ route('today', ['mood' => $mood->value, 'vorschlag' => $suggestion->nextOffset()]) }}" class="btn-outline min-h-12 leading-tight">Anderen Vorschlag</a>
                @else
                    <a href="{{ route('dvds.create') }}" class="btn-outline min-h-12 leading-tight">Video hinzufügen</a>
                @endif
                <a href="{{ route('timer') }}" class="btn-outline min-h-12 leading-tight">Eigenes Video wählen</a>
            </div>
        </section>

        {{-- Progress & rewards strip --}}
        <div class="grid gap-4">
            @php $maxDay = max(1, max(array_column($days, 'minutes'))); @endphp
            <section class="card p-5" aria-labelledby="week-title">
                <h2 id="week-title" class="text-[14px] font-bold text-text-2">Aktive Minuten · 7 Tage</h2>
                <p class="tabular mt-1 text-[34px] font-extrabold leading-none text-green-text">
                    {{ $weekMinutes }}<span class="ml-1 text-[17px]">Min.</span>
                </p>
                <div class="mt-4 grid h-[96px] grid-cols-7 items-end gap-2" role="img"
                     aria-label="Aktive Minuten der letzten 7 Tage: {{ collect($days)->map(fn ($d) => $d['date']->locale('de')->isoFormat('dd').' '.$d['minutes'].' Min.')->implode(', ') }}">
                    @foreach ($days as $day)
                        <div class="flex h-full flex-col justify-end">
                            @if ($day['minutes'] > 0)
                                <div class="rounded-md {{ $day['isToday'] ? 'bg-orange' : 'bg-green' }}"
                                     style="height: {{ max(10, round($day['minutes'] / $maxDay * 100)) }}%"></div>
                            @elseif ($day['isToday'])
                                <div class="h-2 rounded-md border border-dashed border-orange"></div>
                            @else
                                <div class="h-1.5 rounded-md bg-surface-2"></div>
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="mt-1.5 grid grid-cols-7 gap-2 text-center text-[12.5px] font-bold" aria-hidden="true">
                    @foreach ($days as $day)
                        <span class="{{ $day['isToday'] ? 'text-orange-text' : 'text-muted' }}">{{ $day['label'] }}</span>
                    @endforeach
                </div>
                <p class="mt-3 text-[14px] text-text-2">
                    @if ($lastSession)
                        Letztes Mal {{ $lastSession->activeMinutes() }} Min. · Bestleistung {{ $bestSession?->activeMinutes() }} Min.
                    @else
                        Deine erste Session wartet schon – jede Minute zählt.
                    @endif
                </p>
            </section>

            <section class="card p-5" aria-labelledby="points-title">
                <h2 id="points-title" class="text-[14px] font-bold text-text-2">Punkte</h2>
                <p class="tabular mt-1 text-[34px] font-extrabold leading-none text-yellow">
                    {{ number_format($points['balance'], 0, ',', '.') }}<span class="ml-1 text-[17px]">Pkt.</span>
                </p>
                @if ($goals['nextGoal'])
                    <x-progress-bar class="mt-4" :value="$points['balance']" :max="$goals['nextGoal']->points_cost"
                                    label="Fortschritt bis {{ $goals['nextGoal']->title }}" />
                    <p class="mt-2 text-[14px] text-text-2">
                        Noch {{ number_format($goals['nextGoal']->points_cost - $points['balance'], 0, ',', '.') }} Pkt. bis „{{ $goals['nextGoal']->title }}“
                        ({{ number_format($goals['nextGoal']->points_cost, 0, ',', '.') }} Pkt.)
                    </p>
                @elseif (! $goals['affordable'])
                    <p class="mt-2 text-[14px] text-text-2">Leg dir eine Belohnung an – dann weißt du, wofür du tanzt.</p>
                @endif
                @if ($goals['affordable'])
                    <a href="{{ route('progress', ['einloesen' => $goals['affordable']->id]) }}"
                       class="mt-3 inline-flex min-h-11 items-center rounded-full bg-yellow-tint px-3.5 text-[14px] font-extrabold text-yellow hover:brightness-110">
                        {{ $goals['affordable']->title }} einlösbar
                    </a>
                @endif
            </section>
        </div>
    </div>
</x-layouts.app>
