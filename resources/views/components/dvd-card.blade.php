@props(['video'])
@php
    /** @var \App\Models\DvdVideo $video */
    $count = (int) $video->finished_sessions_count;
    $lastMinutes = $video->lastMinutes();
    $editUrl = route('dvds.edit', ['video' => $video] + request()->only('q', 'difficulty', 'sort'));
@endphp
<article {{ $attributes->merge(['class' => 'card relative min-w-0']) }} aria-labelledby="video-{{ $video->id }}-title">
    {{-- Mobile: compact row (whole row opens the edit sheet) --}}
    <div class="flex gap-3.5 p-4 md:hidden">
        <x-disc :difficulty="$video->difficulty" :size="48" />
        <div class="min-w-0 flex-1">
            <h2 id="video-{{ $video->id }}-title" class="truncate text-[17px] font-extrabold">
                <a href="{{ $editUrl }}" class="after:absolute after:inset-0 after:rounded-[var(--radius-card)] focus:outline-none">
                    {{ $video->title }}<span class="sr-only"> bearbeiten</span>
                </a>
            </h2>
            <p class="truncate text-[14px] text-text-2">
                {{ $video->dvd_label }}@if ($video->estimated_minutes) · Richtdauer {{ $video->estimated_minutes }} Min.@endif
            </p>
            @if ($video->description)
                <p class="mt-0.5 truncate text-[14px] text-text">{{ $video->description }}</p>
            @endif
            <div class="mt-2 flex flex-wrap items-center gap-x-2.5 gap-y-1">
                <x-badge :difficulty="$video->difficulty" />
                <span class="text-[13px] text-text-2">
                    {{ $count }}× getanzt @if ($lastMinutes)· zuletzt {{ $lastMinutes }} Min.@endif
                </span>
            </div>
        </div>
    </div>

    {{-- Tablet / desktop: full card --}}
    <div class="hidden h-full flex-col p-5 md:flex">
        <div class="flex items-start gap-3.5">
            <x-disc :difficulty="$video->difficulty" :size="52" />
            <div class="min-w-0 flex-1">
                <h2 class="text-[18px] font-extrabold leading-tight">{{ $video->title }}</h2>
                <p class="mt-0.5 text-[14px] text-text-2">{{ $video->dvd_label }}</p>
            </div>
            <x-badge :difficulty="$video->difficulty" />
        </div>
        @if ($video->description)
            <p class="mt-3.5 text-[15px]">{{ $video->description }}</p>
        @endif
        @if ($video->notes)
            <p class="mt-3 rounded-2xl bg-bg px-3.5 py-2.5 text-[14px] italic text-text-2">Notiz: „{{ $video->notes }}“</p>
        @endif
        <div class="min-h-4 flex-1" aria-hidden="true"></div>
        <div class="flex items-end justify-between gap-3 border-t border-line-soft pt-3.5">
            <dl class="flex gap-4 text-[13px]">
                <div>
                    <dt class="text-text-2">Richtdauer</dt>
                    <dd class="tabular text-[15px] font-extrabold">{{ $video->estimated_minutes ? $video->estimated_minutes.' Min.' : '–' }}</dd>
                </div>
                <div>
                    <dt class="text-text-2">Sessions</dt>
                    <dd class="tabular text-[15px] font-extrabold">{{ $count }}</dd>
                </div>
                <div>
                    <dt class="text-text-2">Zuletzt</dt>
                    <dd class="tabular text-[15px] font-extrabold">{{ $lastMinutes ? $lastMinutes.' Min.' : '–' }}</dd>
                </div>
            </dl>
            <a href="{{ $editUrl }}" class="inline-flex min-h-11 items-center rounded-xl px-2 text-[15px] font-extrabold text-orange-text hover:text-orange">
                Bearbeiten<span class="sr-only">: {{ $video->title }}</span>
            </a>
        </div>
    </div>
</article>
