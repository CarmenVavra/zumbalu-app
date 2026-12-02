<x-layouts.app title="Timer">
    <h1 class="h1">Timer</h1>
    <p class="mt-2 text-[16px] text-text-2">Wähl ein Video aus deinem Katalog – oder tanz einfach frei.</p>

    <form method="POST" action="{{ route('sessions.store') }}" class="mt-6 grid items-start gap-5 xl:grid-cols-[1.4fr_1fr] xl:gap-6">
        @csrf
        <input type="hidden" name="mood_before" value="{{ $mood->value }}">

        <fieldset class="card p-5 md:p-6">
            <legend class="sr-only">Video wählen</legend>
            <p class="text-[17px] font-extrabold" aria-hidden="true">Video wählen</p>
            <div class="mt-4 grid grid-cols-1 gap-2.5 md:grid-cols-2">
                <label class="flex min-h-16 cursor-pointer items-center gap-3 rounded-[18px] border border-line bg-bg p-3 has-[:checked]:border-orange has-[:checked]:bg-orange-tint">
                    <input type="radio" name="dvd_video_id" value="" class="sr-only" @checked($selectedId === null)>
                    <x-disc :size="40" />
                    <span>
                        <span class="block text-[15px] font-extrabold">Freies Training</span>
                        <span class="block text-[13px] text-muted">Ohne bestimmtes Video</span>
                    </span>
                </label>
                @foreach ($videos as $video)
                    <label class="flex min-h-16 cursor-pointer items-center gap-3 rounded-[18px] border border-line bg-bg p-3 has-[:checked]:border-orange has-[:checked]:bg-orange-tint">
                        <input type="radio" name="dvd_video_id" value="{{ $video->id }}" class="sr-only" @checked($selectedId === $video->id)>
                        <x-disc :difficulty="$video->difficulty" :size="40" />
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-[15px] font-extrabold">{{ $video->title }}</span>
                            <span class="block truncate text-[13px] text-muted">{{ $video->dvd_label }}@if ($video->estimated_minutes) · {{ $video->estimated_minutes }} Min.@endif</span>
                        </span>
                        <x-badge :difficulty="$video->difficulty" />
                    </label>
                @endforeach
            </div>
            @if ($videos->isEmpty())
                <p class="mt-4 text-[15px] text-text-2">
                    Noch keine Videos im Katalog. <a href="{{ route('dvds.create') }}" class="link">Leg dein erstes Video an</a> – eine DVD, ein Track, fertig.
                </p>
            @endif
            @error('dvd_video_id')
                <p class="mt-3 text-[14px] font-semibold text-red">{{ $message }}</p>
            @enderror
        </fieldset>

        <div class="card p-5 md:p-6">
            <p id="target-label" class="text-[17px] font-extrabold">Dein Ziel heute</p>
            <p class="mt-1 text-[14px] text-text-2">{{ $duration->reason }}</p>
            <div class="mt-4 flex items-center justify-between gap-4" x-data="stepper({{ $duration->targetMinutes }}, 1, 180)">
                <button type="button" x-on:click="dec()" class="grid size-12 place-items-center rounded-full border border-field hover:bg-surface-2" aria-label="Eine Minute weniger">
                    <x-icon name="minus" :size="22" />
                </button>
                <p class="tabular text-[40px] font-extrabold leading-none text-orange" aria-live="polite">
                    <span x-text="value">{{ $duration->targetMinutes }}</span><span class="ml-1 text-[18px]">Min.</span>
                </p>
                <input type="hidden" name="target_minutes" :value="value" value="{{ $duration->targetMinutes }}" aria-labelledby="target-label">
                <button type="button" x-on:click="inc()" class="grid size-12 place-items-center rounded-full border border-field hover:bg-surface-2" aria-label="Eine Minute mehr">
                    <x-icon name="plus" :size="22" />
                </button>
            </div>
            <dl class="mt-5 grid grid-cols-2 gap-3 text-[14px]">
                <div class="rounded-2xl bg-bg p-3">
                    <dt class="text-muted">Letztes Mal</dt>
                    <dd class="tabular text-[18px] font-extrabold">{{ $lastSession ? $lastSession->activeMinutes().' Min.' : '–' }}</dd>
                </div>
                <div class="rounded-2xl bg-bg p-3">
                    <dt class="text-muted">Bestleistung</dt>
                    <dd class="tabular text-[18px] font-extrabold">{{ $bestSession ? $bestSession->activeMinutes().' Min.' : '–' }}</dd>
                </div>
            </dl>
            <button type="submit" class="btn-primary mt-5 w-full text-[17px]">
                <x-icon name="play" :size="18" /> Timer starten
            </button>
        </div>
    </form>
</x-layouts.app>
