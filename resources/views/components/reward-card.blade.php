@props(['reward', 'balance'])
@php
    /** @var \App\Models\Reward $reward */
    $affordable = $balance >= $reward->points_cost;
    $fmt = fn (int $n) => number_format($n, 0, ',', '.');
@endphp
<article {{ $attributes->merge(['class' => 'card p-4 md:p-5']) }} aria-labelledby="reward-{{ $reward->id }}-title">
    <div class="flex items-start gap-3.5">
        <span class="grid size-12 shrink-0 place-items-center rounded-full bg-yellow-tint text-yellow"><x-icon name="gift" :size="22" /></span>
        <div class="min-w-0 flex-1">
            <h4 id="reward-{{ $reward->id }}-title" class="text-[17px] font-extrabold leading-tight">{{ $reward->title }}</h4>
            <p class="tabular mt-0.5 text-[15px] font-extrabold text-yellow">{{ $fmt($reward->points_cost) }} Pkt.</p>
            @if ($reward->description)
                <p class="mt-1 text-[14px] text-text-2">{{ $reward->description }}</p>
            @endif
            @if ($reward->redemptions_count)
                <p class="mt-1 text-[13px] text-muted">Schon {{ $reward->redemptions_count }}× eingelöst</p>
            @endif
        </div>
        <a href="{{ route('rewards.edit', $reward) }}" class="-mr-1 inline-flex min-h-11 items-center rounded-xl px-2 text-[14px] font-extrabold text-orange-text hover:text-orange">
            Bearbeiten<span class="sr-only">: {{ $reward->title }}</span>
        </a>
    </div>

    @if ($affordable)
        <div class="mt-3 flex items-center justify-between gap-3">
            <span class="rounded-full bg-green-tint px-3 py-1 text-[13px] font-extrabold text-green-text">Jetzt einlösbar</span>
            <button type="button" class="btn min-h-12 bg-orange px-6 text-[16px] font-extrabold text-on-orange hover:bg-orange-hover"
                    x-on:click="$dispatch('open-dialog', { id: 'redeem', title: @js($reward->title), cost: {{ $reward->points_cost }}, action: @js(route('rewards.redeem', $reward)) })">
                Einlösen
            </button>
        </div>
    @else
        <x-progress-bar class="mt-3" :value="$balance" :max="$reward->points_cost" label="Fortschritt bis {{ $reward->title }}" />
        <div class="mt-1.5 flex justify-between gap-3 text-[13px] text-text-2">
            <span class="tabular">{{ $fmt($balance) }} / {{ $fmt($reward->points_cost) }} Pkt.</span>
            <span class="tabular">noch {{ $fmt($reward->points_cost - $balance) }} Pkt.</span>
        </div>
    @endif
</article>
