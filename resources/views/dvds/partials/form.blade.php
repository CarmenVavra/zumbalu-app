@php
    /** @var \App\Models\DvdVideo $video */
    $exists = $video->exists;
    $currentDifficulty = old('difficulty', $video->difficulty?->value ?? 'medium');
    $minutes = old('estimated_minutes', $video->estimated_minutes);
@endphp
<x-dialog id="video-form" variant="drawer" :open="true" :close-url="$closeUrl">
    <div class="px-5 pb-4 pt-3 md:px-7 md:pt-7">
        <div class="flex items-center justify-between gap-3">
            <h2 id="video-form-title" class="text-[22px] font-extrabold">{{ $exists ? 'Video bearbeiten' : 'Video hinzufügen' }}</h2>
            <button type="button" x-on:click="close()" class="grid size-11 place-items-center rounded-full bg-surface hover:bg-surface-2" aria-label="Schließen">
                <x-icon name="close" :size="22" />
            </button>
        </div>

        <form method="POST" action="{{ $exists ? route('dvds.update', $video) : route('dvds.store') }}" class="mt-4 space-y-4" novalidate>
            @csrf
            @if ($exists) @method('PUT') @endif

            <div>
                <label for="title" class="label">Titel</label>
                <input id="title" name="title" type="text" maxlength="120" required value="{{ old('title', $video->title) }}"
                       class="field @error('title') field-error @enderror" @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
                @error('title') <p id="title-error" class="mt-1.5 text-[14px] font-semibold text-red">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="dvd_label" class="label">DVD-Zuordnung</label>
                <input id="dvd_label" name="dvd_label" type="text" maxlength="80" required placeholder="z. B. DVD 1 – Track 3"
                       value="{{ old('dvd_label', $video->dvd_label) }}"
                       class="field @error('dvd_label') field-error @enderror" @error('dvd_label') aria-invalid="true" aria-describedby="dvd_label-error" @enderror>
                @error('dvd_label') <p id="dvd_label-error" class="mt-1.5 text-[14px] font-semibold text-red">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="label">Kurze Beschreibung</label>
                <textarea id="description" name="description" rows="2" maxlength="500"
                          class="field py-3 @error('description') field-error @enderror">{{ old('description', $video->description) }}</textarea>
                @error('description') <p class="mt-1.5 text-[14px] font-semibold text-red">{{ $message }}</p> @enderror
            </div>

            <fieldset>
                <legend class="label">Schwierigkeitsgrad</legend>
                <div class="grid grid-cols-3 gap-2">
                    @foreach (\App\Enums\Difficulty::cases() as $option)
                        @php
                            $checkedClass = match ($option->tone()) {
                                'green' => 'has-[:checked]:border-green has-[:checked]:bg-green-tint has-[:checked]:text-green-text',
                                'yellow' => 'has-[:checked]:border-yellow has-[:checked]:bg-yellow-tint has-[:checked]:text-yellow',
                                default => 'has-[:checked]:border-orange has-[:checked]:bg-orange-tint has-[:checked]:text-orange-text',
                            };
                        @endphp
                        <label class="flex min-h-[52px] cursor-pointer items-center justify-center rounded-[15px] border border-field px-2 text-center text-[14px] font-extrabold leading-tight has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-orange {{ $checkedClass }}">
                            <input type="radio" name="difficulty" value="{{ $option->value }}" class="sr-only" @checked($currentDifficulty === $option->value)>
                            {{ $option->label() }}
                        </label>
                    @endforeach
                </div>
                @error('difficulty') <p class="mt-1.5 text-[14px] font-semibold text-red">{{ $message }}</p> @enderror
            </fieldset>

            <div class="flex items-center justify-between gap-3" x-data="stepper(@js($minutes), 1, 180)">
                <span id="minutes-label" class="text-[14px] font-bold">Richtdauer</span>
                <div class="flex items-center gap-3">
                    <button type="button" x-on:click="dec()" class="grid size-11 place-items-center rounded-full border border-field hover:bg-surface-2" aria-label="Richtdauer verringern">
                        <x-icon name="minus" :size="20" />
                    </button>
                    <p class="tabular min-w-[84px] text-center text-[20px] font-extrabold" aria-live="polite">
                        <span x-text="value ?? '–'">{{ $minutes ?? '–' }}</span> Min.
                    </p>
                    <input type="hidden" name="estimated_minutes" :value="value ?? ''" value="{{ $minutes }}" aria-labelledby="minutes-label">
                    <button type="button" x-on:click="inc()" class="grid size-11 place-items-center rounded-full border border-field hover:bg-surface-2" aria-label="Richtdauer erhöhen">
                        <x-icon name="plus" :size="20" />
                    </button>
                </div>
            </div>
            @error('estimated_minutes') <p class="-mt-2 text-[14px] font-semibold text-red">{{ $message }}</p> @enderror

            <div>
                <label for="notes" class="label">Persönliche Notiz</label>
                <textarea id="notes" name="notes" rows="2" maxlength="500" placeholder="z. B. Platz zum Seitwärts-Tanzen freiräumen"
                          class="field py-3 @error('notes') field-error @enderror">{{ old('notes', $video->notes) }}</textarea>
                @error('notes') <p class="mt-1.5 text-[14px] font-semibold text-red">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn-primary w-full text-[17px]">Speichern</button>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ $closeUrl }}" class="btn-outline min-h-[52px]">Abbrechen</a>
                @if ($exists)
                    <button type="button" class="btn-ghost-danger min-h-[52px]"
                            x-on:click="$dispatch('open-dialog', { id: 'delete-video' })">Video löschen</button>
                @endif
            </div>
        </form>
    </div>
</x-dialog>

@if ($exists)
    <x-dialog id="delete-video">
        <div class="p-6 text-center">
            <span class="mx-auto grid size-14 place-items-center rounded-full bg-red-tint text-red"><x-icon name="trash" :size="26" /></span>
            <h2 id="delete-video-title" class="mt-4 text-[21px] font-extrabold">„{{ $video->title }}“ löschen?</h2>
            <p class="mt-2 text-[15px] text-text-2">Das Video verschwindet aus deinem Katalog. Deine bisherigen Sessions und Minuten bleiben erhalten.</p>
            <form method="POST" action="{{ route('dvds.destroy', $video) }}" class="mt-6 grid gap-3">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger w-full">Löschen</button>
                <button type="button" class="btn-outline min-h-14 w-full" x-on:click="close()">Abbrechen</button>
            </form>
        </div>
    </x-dialog>
@endif
