<x-layouts.app title="Geschafft!">
    @php
        /** @var \App\Models\WorkoutSession $workout */
        $moodBefore = $workout->mood_before?->scale();
        $nextGoal = $goals['nextGoal'];
        $affordable = $goals['affordable'];
    @endphp

    {{-- Dimmed background summary (visible behind the sheet) --}}
    <div aria-hidden="true" class="opacity-40">
        <h1 class="h1">Geschafft!</h1>
        <p class="mt-2 text-[16px] text-text-2">{{ $workout->displayTitle() }} · {{ $minutes }} Min. aktiv</p>
    </div>

    <x-dialog id="session-complete" variant="sheet" :open="true" :close-url="route('today')">
        <div class="relative px-5 pb-2 pt-4 md:px-7 md:pt-7">
            {{-- Confetti (decorative, hidden with reduced motion) --}}
            <div class="confetti pointer-events-none absolute inset-x-0 top-0 h-24" aria-hidden="true">
                <span class="absolute left-[12%] top-3 size-2.5 rounded-full bg-orange [animation-delay:.05s]"></span>
                <span class="absolute left-[46%] top-2 h-2 w-3 rotate-12 rounded-sm bg-green [animation-delay:.2s]"></span>
                <span class="absolute left-[64%] top-6 size-2 rotate-45 bg-yellow [animation-delay:.1s]"></span>
                <span class="absolute left-[85%] top-4 size-2.5 rounded-full bg-orange [animation-delay:.3s]"></span>
                <span class="absolute left-[30%] top-10 size-2 rotate-45 bg-yellow [animation-delay:.25s]"></span>
                <span class="absolute left-[92%] top-14 h-2 w-3 -rotate-12 rounded-sm bg-green [animation-delay:.15s]"></span>
            </div>

            <div class="flex items-center gap-5">
                <div class="relative grid size-[132px] shrink-0 place-items-center rounded-full border-[12px] border-green">
                    <div class="text-center">
                        <p class="tabular text-[40px] font-extrabold leading-none">{{ $minutes }}</p>
                        <p class="text-[13px] font-bold text-text-2">Min. aktiv</p>
                    </div>
                </div>
                <div class="min-w-0">
                    <h2 id="session-complete-title" class="text-[32px] font-extrabold leading-none tracking-[-0.025em] text-orange-text">Geschafft!</h2>
                    <p class="mt-1.5 text-[15px] text-text-2">{{ $workout->displayTitle() }} · aktiv getanzt</p>
                    <p class="mt-2.5 rounded-2xl bg-green-tint px-3 py-2 text-[14px] font-extrabold leading-snug text-green-text">
                        @if ($delta === null)
                            Deine erste Session – willkommen!
                        @elseif ($delta > 0)
                            +{{ $delta }} {{ $delta === 1 ? 'Minute' : 'Minuten' }} mehr als beim letzten Mal!
                        @elseif ($delta === 0)
                            Genau wie letztes Mal – schön konstant!
                        @else
                            Heute etwas kürzer – und trotzdem dabei. Das zählt!
                        @endif
                    </p>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-3 gap-2.5">
                <div class="rounded-[18px] border border-line bg-surface p-3">
                    <p class="text-[13px] text-text-2">Letztes Mal</p>
                    <p class="tabular text-[18px] font-extrabold">{{ $previousMinutes !== null ? $previousMinutes.' Min.' : '–' }}</p>
                </div>
                <div class="rounded-[18px] border border-line bg-surface p-3">
                    <p class="text-[13px] text-text-2">Bestleistung bisher</p>
                    <p class="tabular text-[18px] font-extrabold">{{ $previousBestMinutes !== null ? $previousBestMinutes.' Min.' : '–' }}</p>
                </div>
                @if ($isNewBest)
                    <div class="rounded-[18px] border border-yellow/40 bg-yellow-tint p-3 text-yellow">
                        <p class="flex items-center gap-1 text-[13px] font-extrabold"><x-icon name="spark" :size="13" /> Neue Bestmarke</p>
                        <p class="tabular text-[18px] font-extrabold">{{ $minutes }} Min.</p>
                    </div>
                @else
                    <div class="rounded-[18px] border border-line bg-surface p-3">
                        <p class="text-[13px] text-text-2">Heute</p>
                        <p class="tabular text-[18px] font-extrabold">{{ $minutes }} Min.</p>
                    </div>
                @endif
            </div>

            {{-- Mood after (optional) --}}
            <fieldset class="mt-4 rounded-[22px] border border-line bg-surface p-4"
                      x-data="moodAfter(@js(route('sessions.mood', $workout)), @js($workout->mood_after))">
                <div class="flex items-baseline justify-between gap-3">
                    <legend class="text-[15px] font-extrabold">Stimmung danach <span class="font-semibold text-muted">(optional)</span></legend>
                    @if ($moodBefore)
                        <p class="text-[14px] font-bold text-green-text" x-show="value" x-cloak aria-live="polite">
                            Vorher {{ $moodBefore }} → jetzt <span x-text="value"></span>
                        </p>
                    @endif
                </div>
                <div class="mt-3 flex justify-between gap-2">
                    @for ($i = 1; $i <= 5; $i++)
                        <button type="button" x-on:click="pick({{ $i }})"
                                class="grid size-11 place-items-center rounded-full border text-[17px] font-extrabold transition-colors md:size-12"
                                :class="value === {{ $i }} ? 'border-orange bg-orange text-on-orange' : '{{ $moodBefore === $i ? 'border-green text-text' : 'border-field text-text' }}'"
                                :aria-pressed="(value === {{ $i }}).toString()"
                                aria-label="Stimmung {{ $i }} von 5">{{ $i }}</button>
                    @endfor
                </div>
                <div class="mt-2 flex justify-between text-[13px] text-text-2" aria-hidden="true">
                    <span>Erschöpft</span><span>Energiegeladen</span>
                </div>
            </fieldset>

            {{-- Points --}}
            <section class="mt-4 rounded-[22px] border border-yellow/30 bg-yellow-tint p-4" aria-labelledby="points-earned">
                <div class="flex items-baseline justify-between gap-3">
                    <h3 id="points-earned" class="text-[15px] font-extrabold text-yellow">Punkte verdient</h3>
                    <p class="tabular text-[28px] font-extrabold text-yellow">+{{ number_format($workout->points_awarded, 0, ',', '.') }} Pkt.</p>
                </div>
                @if ($transactions->isEmpty())
                    <p class="mt-1 text-[14px] text-text-2">Punkte gibt es ab einer aktiven Minute – beim nächsten Mal klappt's!</p>
                @else
                    <dl class="mt-2 space-y-1.5 text-[15px]">
                        @foreach ($transactions as $transaction)
                            <div class="flex justify-between gap-3">
                                <dt>{{ $transaction->reason }}</dt>
                                <dd class="tabular font-extrabold">+{{ $transaction->points }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
                @if ($nextGoal)
                    <x-progress-bar class="mt-3" :value="$points['balance']" :max="$nextGoal->points_cost" label="Fortschritt bis {{ $nextGoal->title }}" />
                    <p class="mt-1.5 text-[14px] text-text-2">
                        {{ number_format($points['balance'], 0, ',', '.') }} / {{ number_format($nextGoal->points_cost, 0, ',', '.') }} Pkt. bis „{{ $nextGoal->title }}“
                    </p>
                @endif
            </section>

            <div class="mt-5 grid gap-3">
                @if ($affordable)
                    <a href="{{ route('progress', ['einloesen' => $affordable->id]) }}" class="btn-primary w-full flex-col !gap-0 py-2 leading-tight">
                        <span class="flex items-center gap-2 text-[17px]"><x-icon name="gift" :size="20" /> Belohnung einlösen</span>
                        <span class="text-[13px] font-semibold">{{ $affordable->title }} · {{ number_format($affordable->points_cost, 0, ',', '.') }} Pkt.</span>
                    </a>
                @endif
                <a href="{{ route('today') }}" class="btn-outline min-h-14 w-full text-[16px]">Zurück zu Heute</a>
            </div>
        </div>
    </x-dialog>
</x-layouts.app>
