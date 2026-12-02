<x-layouts.app title="Fortschritt">
    @php
        $fmt = fn (int $n) => number_format($n, 0, ',', '.');
        $balance = $points['balance'];
        $redeemReward = $redeemId ? $rewards->firstWhere('id', $redeemId) : null;
        // Tab state lives only in data-active (set by server, updated by Alpine). Inactive panels are
        // hidden on mobile and desktop, while tablet (md–xl) shows both sections stacked.
        $panelClass = 'data-[active=false]:hidden md:data-[active=false]:block xl:data-[active=false]:hidden';
    @endphp

    <div x-data="{ tab: @js($tab) }"
         @if ($redeemReward && $balance >= $redeemReward->points_cost)
             x-init="$nextTick(() => $dispatch('open-dialog', { id: 'redeem', title: @js($redeemReward->title), cost: {{ $redeemReward->points_cost }}, action: @js(route('rewards.redeem', $redeemReward)) }))"
         @endif>
        <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
            <h1 class="h1">Fortschritt</h1>
            <div role="tablist" aria-label="Fortschritt-Bereiche"
                 class="grid grid-cols-2 gap-1 rounded-[20px] border border-line bg-surface p-1 md:hidden xl:grid xl:w-[340px]">
                @foreach (['verlauf' => 'Verlauf', 'belohnungen' => 'Belohnungen'] as $key => $label)
                    <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}"
                            x-on:click="tab = '{{ $key }}'; history.replaceState(null, '', '?tab={{ $key }}')"
                            aria-selected="{{ $tab === $key ? 'true' : 'false' }}" :aria-selected="(tab === '{{ $key }}').toString()"
                            class="min-h-12 rounded-2xl text-[16px] font-extrabold text-text-2 transition-colors hover:text-text
                                   aria-selected:bg-orange aria-selected:text-on-orange aria-selected:hover:text-on-orange">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- ===================== Verlauf ===================== --}}
        <section id="panel-verlauf" role="tabpanel" aria-labelledby="tab-verlauf" class="mt-5 {{ $panelClass }}"
                 data-active="{{ $tab === 'verlauf' ? 'true' : 'false' }}" :data-active="(tab === 'verlauf').toString()">
            <h2 class="sr-only">Verlauf</h2>
            <div class="grid grid-cols-2 gap-3 xl:grid-cols-4 xl:gap-4">
                <x-stat-tile label="Diese Woche" :value="$thisWeek['minutes']" unit="Min." tone="green"
                             :sub="$thisWeek['sessions'].' '.($thisWeek['sessions'] === 1 ? 'Session' : 'Sessions')" />
                <x-stat-tile class="hidden xl:block" label="Letzte Woche" :value="$lastWeek['minutes']" unit="Min."
                             :sub="$lastWeek['sessions'].' '.($lastWeek['sessions'] === 1 ? 'Session' : 'Sessions')" />
                <x-stat-tile label="Bestleistung" :value="$bestSession?->activeMinutes() ?? 0" unit="Min." tone="yellow"
                             :sub="$bestSession?->ended_at?->locale('de')->isoFormat('dd DD.MM.')" />
                <x-stat-tile class="hidden xl:block" :label="'Sessions seit '.($overall['since']?->format('j.n.') ?? '–')" :value="$overall['count']"
                             :sub="$overall['count'] > 1 ? 'von '.$overall['firstMinutes'].' auf '.$bestSession?->activeMinutes().' Min.' : null" />
            </div>

            @if ($history->isEmpty())
                <x-empty-state class="mt-4" icon="chart" title="Noch keine Sessions"
                               text="Deine erste Session wartet schon. Jede Minute landet hier – ganz ohne Druck.">
                    <a href="{{ route('today') }}" class="btn-primary"><x-icon name="play" :size="18" /> Los geht's</a>
                </x-empty-state>
            @else
                <div class="mt-4 grid grid-cols-1 items-start gap-4 xl:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)] xl:gap-5">
                    <section class="card p-5" aria-labelledby="chart-title">
                        <h3 id="chart-title" class="text-[17px] font-extrabold">Aktive Minuten pro Session</h3>
                        @if ($overall['count'] >= 2 && $chartSessions->isNotEmpty())
                            <p class="text-[14px] font-bold text-green-text">
                                Von {{ $overall['firstMinutes'] }} auf {{ $chartSessions->last()->activeMinutes() }} Minuten in {{ $overall['weeks'] }} {{ $overall['weeks'] === 1 ? 'Woche' : 'Wochen' }}
                            </p>
                        @endif
                        <x-minutes-chart class="mt-4" :sessions="$chartSessions" :best-id="$bestSession?->id" />
                    </section>

                    <section class="card p-5" aria-labelledby="history-title">
                        <h3 id="history-title" class="text-[17px] font-extrabold">Session-Verlauf</h3>
                        <ul class="mt-2 divide-y divide-line-soft">
                            @foreach ($history as $row)
                                @php
                                    $s = $row['session'];
                                    $d = $row['delta'];
                                @endphp
                                <li class="grid grid-cols-[56px_1fr_auto_auto] items-center gap-3 py-3">
                                    <p class="text-[13px] leading-tight text-text-2">
                                        {{ $s->ended_at->locale('de')->isoFormat('dd') }}<br>
                                        <span class="tabular text-[15px] font-extrabold text-text">{{ $s->ended_at->format('d.m.') }}</span>
                                    </p>
                                    <div class="min-w-0">
                                        <p class="truncate text-[15px] font-extrabold">{{ $s->displayTitle() }}</p>
                                        @if ($row['isBest'])
                                            <span class="mt-0.5 inline-block rounded-full bg-yellow-tint px-2 py-0.5 text-[12.5px] font-extrabold text-yellow">Bestleistung</span>
                                        @endif
                                    </div>
                                    <p class="tabular text-[16px] font-extrabold">{{ $row['minutes'] }} Min.</p>
                                    @if ($d === null)
                                        <span class="w-12"></span>
                                    @else
                                        <span class="tabular w-12 rounded-full py-1 text-center text-[13px] font-extrabold {{ $d > 0 ? 'bg-green-tint text-green-text' : 'bg-surface-2 text-text-2' }}"
                                              aria-label="{{ $d > 0 ? $d.' Minuten mehr' : ($d === 0 ? 'gleich lang' : abs($d).' Minuten weniger') }} als die Session davor">
                                            {{ $d > 0 ? '+'.$d : ($d === 0 ? '±0' : '−'.abs($d)) }}
                                        </span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </section>
                </div>
            @endif
        </section>

        {{-- ===================== Belohnungen ===================== --}}
        <section id="panel-belohnungen" role="tabpanel" aria-labelledby="tab-belohnungen" class="mt-5 md:mt-8 xl:mt-5 {{ $panelClass }}"
                 data-active="{{ $tab === 'belohnungen' ? 'true' : 'false' }}" :data-active="(tab === 'belohnungen').toString()">
            <h2 class="sr-only">Belohnungen</h2>
            <div class="grid grid-cols-1 items-start gap-4 md:grid-cols-[minmax(0,1fr)_minmax(0,1.2fr)] xl:gap-5">
                <div class="grid grid-cols-1 gap-4">
                    <section class="rounded-[24px] border border-yellow/30 bg-yellow-tint p-5" aria-labelledby="balance-title">
                        <h3 id="balance-title" class="text-[15px] font-extrabold text-yellow">Dein Guthaben</h3>
                        <p class="tabular mt-1 text-[56px] font-extrabold leading-none tracking-[-0.03em] text-yellow">
                            {{ $fmt($balance) }}<span class="ml-1.5 text-[22px]">Pkt.</span>
                        </p>
                        <p class="mt-3 flex gap-5 text-[14px] text-text-2">
                            <span>Verdient: <span class="tabular">{{ $fmt($points['earned']) }}</span></span>
                            <span>Eingelöst: <span class="tabular">{{ $fmt($points['redeemed']) }}</span></span>
                        </p>
                    </section>

                    <section class="card hidden p-5 md:block" aria-labelledby="ledger-title">
                        <h3 id="ledger-title" class="text-[17px] font-extrabold">Punkteverlauf</h3>
                        @if ($transactions->isEmpty())
                            <p class="mt-2 text-[15px] text-text-2">Hier erscheinen deine Punkte, sobald du die erste Session geschafft hast.</p>
                        @else
                            <ul class="mt-2 divide-y divide-line-soft">
                                @foreach ($transactions as $t)
                                    <li class="grid grid-cols-[86px_1fr_auto] items-center gap-3 py-2.5 text-[14px]">
                                        <span class="tabular text-text-2">{{ $t->occurred_at->locale('de')->isoFormat('dd DD.MM.') }}</span>
                                        <span class="min-w-0">
                                            <span class="block truncate font-extrabold">{{ $t->type === \App\Enums\PointType::Redeem ? $t->reason : ($t->workoutSession?->displayTitle() ?? 'Session') }}</span>
                                            <span class="block truncate text-[13px] text-muted">{{ $t->type === \App\Enums\PointType::Redeem ? 'Belohnung eingelöst' : $t->reason }}</span>
                                        </span>
                                        <span class="tabular font-extrabold {{ $t->points >= 0 ? 'text-green-text' : 'text-yellow' }}">
                                            {{ $t->points >= 0 ? '+'.$fmt($t->points) : '−'.$fmt(abs($t->points)) }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                </div>

                <section aria-labelledby="rewards-title">
                    <div class="flex items-center justify-between gap-3">
                        <h3 id="rewards-title" class="text-[19px] font-extrabold">Meine Belohnungen</h3>
                        <a href="{{ route('rewards.create') }}" class="btn-outline hidden border-orange text-orange-text xl:inline-flex">
                            <x-icon name="plus" :size="18" /> Neue Belohnung
                        </a>
                    </div>
                    <div class="mt-3 grid grid-cols-1 gap-3">
                        @forelse ($rewards as $reward)
                            <x-reward-card :reward="$reward" :balance="$balance" />
                        @empty
                            <p class="card p-5 text-[15px] text-text-2">Noch keine Belohnungen. Was gönnst du dir, wenn du dranbleibst? Ein Spezial-Kaffee, ein neues Workout-Top …</p>
                        @endforelse
                        <a href="{{ route('rewards.create') }}"
                           class="flex min-h-16 items-center justify-center gap-2 rounded-[24px] border-2 border-dashed border-field text-[16px] font-extrabold text-orange-text hover:border-orange">
                            <x-icon name="plus" :size="20" /> Belohnung hinzufügen
                        </a>
                    </div>
                </section>
            </div>
        </section>
    </div>

    {{-- Redeem confirmation --}}
    <x-dialog id="redeem">
        <div class="p-6 text-center" x-data="{ balance: {{ $balance }} }">
            <span class="mx-auto grid size-16 place-items-center rounded-full bg-yellow-tint text-yellow"><x-icon name="gift" :size="28" /></span>
            <h2 id="redeem-title" class="mt-4 text-[21px] font-extrabold">Belohnung einlösen?</h2>
            <p class="mt-1 text-[16px] font-extrabold text-yellow" x-text="payload.title"></p>
            <dl class="mt-4 rounded-[18px] bg-bg p-4 text-[15px]">
                <div class="flex justify-between"><dt>Kosten</dt><dd class="tabular font-extrabold"><span x-text="payload.cost"></span> Pkt.</dd></div>
                <div class="mt-1 flex justify-between"><dt>Dein Guthaben</dt><dd class="tabular font-extrabold">{{ $fmt($balance) }} Pkt.</dd></div>
                <div class="mt-2 flex justify-between border-t border-line pt-2 font-extrabold text-green-text"><dt>Danach</dt><dd class="tabular"><span x-text="balance - (payload.cost || 0)"></span> Pkt.</dd></div>
            </dl>
            <form method="POST" :action="payload.action" class="mt-5 grid gap-3">
                @csrf
                <button type="submit" class="btn-primary w-full">Jetzt einlösen</button>
                <button type="button" class="btn-outline min-h-14 w-full" x-on:click="close()">Abbrechen</button>
            </form>
        </div>
    </x-dialog>

    @if ($editingReward)
        @include('progress.partials.reward-form', ['reward' => $editingReward])
    @endif
</x-layouts.app>
