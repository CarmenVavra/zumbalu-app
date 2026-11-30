<x-layouts.app title="Timer">
    @php
        /** @var \App\Models\WorkoutSession $session */
        $video = $session->dvdVideo;
        $radius = 121;
        $circumference = 2 * M_PI * $radius;
        $config = [
            'state' => $state,
            'radius' => $radius,
            'urls' => [
                'pause' => route('sessions.pause', $session),
                'resume' => route('sessions.resume', $session),
            ],
        ];
        $targetMinutes = $session->target_minutes;
        $lastMinutes = $lastSession?->activeMinutes();
        $bestMinutes = $bestSession?->activeMinutes();
        $scale = max($targetMinutes ?? 0, $lastMinutes ?? 0, $bestMinutes ?? 0, 1);
    @endphp

    <h1 class="sr-only">Timer</h1>

    <div x-data="workoutTimer(@js($config))" class="grid items-start gap-5 xl:grid-cols-[1.35fr_1fr] xl:gap-6">
        {{-- Ring & controls --}}
        <section class="xl:card xl:p-8" aria-label="Workout-Timer">
            {{-- Video context (mobile / tablet) --}}
            <div class="card mb-5 p-4 xl:hidden">
                @include('timer.partials.video-context', ['video' => $video, 'session' => $session])
            </div>

            <div class="relative mx-auto aspect-square w-full max-w-[260px] md:max-w-[320px] xl:max-w-[400px]">
                <svg viewBox="0 0 260 260" class="size-full -rotate-90" aria-hidden="true">
                    <circle cx="130" cy="130" r="{{ $radius }}" fill="none" stroke="var(--color-surface-2)" stroke-width="18" />
                    <circle cx="130" cy="130" r="{{ $radius }}" fill="none" stroke-width="18" stroke-linecap="round"
                            class="ring-progress" :stroke="paused ? 'var(--color-yellow)' : 'var(--color-orange)'"
                            stroke-dasharray="{{ $circumference }}" :stroke-dashoffset="mainOffset" stroke-dashoffset="{{ $circumference }}" />
                    <circle cx="130" cy="130" r="{{ $radius }}" fill="none" stroke-width="18" stroke-linecap="round"
                            class="ring-progress" stroke="var(--color-yellow)" x-show="progress > 1" x-cloak
                            stroke-dasharray="{{ $circumference }}" :stroke-dashoffset="bonusOffset" />
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center px-8 text-center">
                    <p class="text-[14px] font-bold md:text-[16px]" :class="paused ? 'eyebrow text-yellow' : 'text-text-2'"
                       x-text="paused ? 'Pausiert' : 'Aktive Zeit'">Aktive Zeit</p>
                    <p class="tabular text-[64px] font-extrabold leading-none tracking-[-0.04em] md:text-[84px] xl:text-[104px]"
                       role="timer" aria-live="off" aria-label="Aktive Zeit" x-text="clock">00:00</p>
                    @if ($targetMinutes)
                        <p class="mt-1 text-[15px] text-text-2 md:text-[17px]">von <span class="tabular" x-text="targetClock"></span></p>
                    @endif
                    <p class="mt-3 max-w-[230px] rounded-full px-3 py-1 text-[13px] font-extrabold leading-tight md:text-[14px]"
                       :class="paused ? 'bg-yellow-tint text-yellow' : 'bg-green-tint text-green-text'"
                       aria-live="polite" x-text="hint"></p>
                </div>
            </div>

            {{-- Stat tiles (mobile / tablet) --}}
            <div class="mt-5 grid grid-cols-2 gap-3 xl:hidden">
                <div class="rounded-[20px] border p-3.5" :class="paused ? 'border-yellow/40 bg-yellow-tint' : 'border-line bg-surface'">
                    <p class="text-[13px] font-bold" :class="paused ? 'text-yellow' : 'text-muted'">Pause</p>
                    <p class="tabular text-[24px] font-extrabold" :class="paused ? 'text-yellow' : ''" x-text="pauseClock">00:00</p>
                </div>
                <div class="rounded-[20px] border border-line bg-surface p-3.5">
                    <p class="text-[13px] font-bold text-muted">Letztes Mal</p>
                    <p class="tabular text-[24px] font-extrabold">{{ $lastMinutes !== null ? sprintf('%02d:00', $lastMinutes) : '–' }}</p>
                </div>
            </div>

            {{-- Controls --}}
            <div class="mt-7 flex flex-col items-center gap-4">
                <button type="button" x-on:click="toggle()" :disabled="busy"
                        class="flex items-center justify-center gap-3 bg-orange font-extrabold text-on-orange shadow-[var(--shadow-primary)] transition-all hover:bg-orange-hover disabled:opacity-70"
                        :class="paused ? 'h-[88px] w-full rounded-full text-[22px]' : 'size-[88px] rounded-full xl:size-[96px]'"
                        :aria-label="paused ? 'Fortsetzen' : 'Pause'" aria-label="Pause">
                    <span x-show="!paused"><x-icon name="pause" :size="36" /></span>
                    <span x-show="paused" x-cloak class="flex items-center gap-3"><x-icon name="play" :size="26" /> Fortsetzen</span>
                </button>
                <p x-show="!paused" class="-mt-2 text-[15px] font-bold" aria-hidden="true">Pause</p>

                <form method="POST" action="{{ route('sessions.finish', $session) }}" class="w-full">
                    @csrf
                    <button type="submit" class="btn-outline min-h-[54px] w-full text-[17px]">
                        <x-icon name="stop" :size="16" /> Session beenden
                    </button>
                </form>
                <button type="button" class="btn min-h-11 text-[14px] text-muted hover:text-text"
                        x-on:click="$dispatch('open-dialog', { id: 'discard-session' })">
                    Session verwerfen
                </button>
            </div>
        </section>

        {{-- Desktop side column --}}
        <aside class="hidden gap-4 xl:grid">
            <div class="card p-5">
                <p class="eyebrow mb-3 text-muted">Aktuelles Video</p>
                @include('timer.partials.video-context', ['video' => $video, 'session' => $session])
            </div>
            <div class="card p-5">
                <h2 class="text-[17px] font-extrabold">Dein Ziel heute</h2>
                <dl class="mt-4 space-y-3">
                    @foreach ([['Vorschlag', $targetMinutes, 'orange'], ['Letztes Mal', $lastMinutes, 'muted'], ['Bestleistung', $bestMinutes, 'yellow']] as [$label, $value, $tone])
                        <div>
                            <div class="mb-1 flex justify-between text-[14px] font-bold">
                                <dt class="text-text-2">{{ $label }}</dt>
                                <dd class="tabular">{{ $value !== null ? $value.' Min.' : '–' }}</dd>
                            </div>
                            <x-progress-bar :value="$value ?? 0" :max="$scale" :tone="$tone" :label="$label" />
                        </div>
                    @endforeach
                </dl>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="card p-4">
                    <p class="text-[13px] font-bold text-muted">Aktive Zeit</p>
                    <p class="tabular text-[26px] font-extrabold text-green-text" x-text="clock">00:00</p>
                </div>
                <div class="rounded-[24px] border p-4" :class="paused ? 'border-yellow/40 bg-yellow-tint' : 'border-line bg-surface'">
                    <p class="text-[13px] font-bold" :class="paused ? 'text-yellow' : 'text-muted'">Pausen</p>
                    <p class="tabular text-[26px] font-extrabold" :class="paused ? 'text-yellow' : ''" x-text="pauseClock">00:00</p>
                </div>
            </div>
        </aside>
    </div>

    <x-dialog id="discard-session">
        <div class="p-6 text-center">
            <h2 id="discard-session-title" class="text-[21px] font-extrabold">Session verwerfen?</h2>
            <p class="mt-2 text-[15px] text-text-2">Die Zeit dieser Session wird nicht gespeichert und es gibt keine Punkte. Kein Problem – du kannst jederzeit neu starten.</p>
            <form method="POST" action="{{ route('sessions.destroy', $session) }}" class="mt-6 grid gap-3">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger w-full">Verwerfen</button>
                <button type="button" class="btn-outline min-h-14 w-full" x-on:click="close()">Weitertanzen</button>
            </form>
        </div>
    </x-dialog>
</x-layouts.app>
