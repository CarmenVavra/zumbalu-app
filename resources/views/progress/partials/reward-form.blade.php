@php
    /** @var \App\Models\Reward $reward */
    $exists = $reward->exists;
    $closeUrl = route('progress', ['tab' => 'belohnungen']);
@endphp
<x-dialog id="reward-form" variant="drawer" :open="true" :close-url="$closeUrl">
    <div class="px-5 pb-4 pt-3 md:px-7 md:pt-7">
        <div class="flex items-center justify-between gap-3">
            <h2 id="reward-form-title" class="text-[22px] font-extrabold">{{ $exists ? 'Belohnung bearbeiten' : 'Neue Belohnung' }}</h2>
            <button type="button" x-on:click="close()" class="grid size-11 place-items-center rounded-full bg-surface hover:bg-surface-2" aria-label="Schließen">
                <x-icon name="close" :size="22" />
            </button>
        </div>
        <p class="mt-1 text-[15px] text-text-2">Was gönnst du dir, wenn du dranbleibst?</p>

        <form method="POST" action="{{ $exists ? route('rewards.update', $reward) : route('rewards.store') }}" class="mt-4 space-y-4" novalidate>
            @csrf
            @if ($exists) @method('PUT') @endif

            <div>
                <label for="reward-title" class="label">Titel</label>
                <input id="reward-title" name="title" type="text" maxlength="120" required placeholder="z. B. Spezial-Kaffee / Snack"
                       value="{{ old('title', $reward->title) }}"
                       class="field @error('title') field-error @enderror" @error('title') aria-invalid="true" aria-describedby="reward-title-error" @enderror>
                @error('title') <p id="reward-title-error" class="mt-1.5 text-[14px] font-semibold text-red">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="reward-description" class="label">Beschreibung <span class="font-semibold text-muted">(optional)</span></label>
                <textarea id="reward-description" name="description" rows="2" maxlength="500"
                          class="field py-3 @error('description') field-error @enderror">{{ old('description', $reward->description) }}</textarea>
                @error('description') <p class="mt-1.5 text-[14px] font-semibold text-red">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="reward-cost" class="label">Punkte</label>
                <input id="reward-cost" name="points_cost" type="number" inputmode="numeric" min="1" max="100000" step="10" required
                       value="{{ old('points_cost', $reward->points_cost) }}"
                       class="field tabular @error('points_cost') field-error @enderror" @error('points_cost') aria-invalid="true" aria-describedby="reward-cost-error" @enderror>
                <p class="mt-1.5 text-[13px] text-muted">Zur Orientierung: 10 Minuten Tanzen bringen etwa 50–100 Pkt.</p>
                @error('points_cost') <p id="reward-cost-error" class="mt-1 text-[14px] font-semibold text-red">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn-primary w-full text-[17px]">Speichern</button>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ $closeUrl }}" class="btn-outline min-h-[52px]">Abbrechen</a>
                @if ($exists)
                    <button type="button" class="btn-ghost-danger min-h-[52px]"
                            x-on:click="$dispatch('open-dialog', { id: 'delete-reward' })">Löschen</button>
                @endif
            </div>
        </form>
    </div>
</x-dialog>

@if ($exists)
    <x-dialog id="delete-reward">
        <div class="p-6 text-center">
            <span class="mx-auto grid size-14 place-items-center rounded-full bg-red-tint text-red"><x-icon name="trash" :size="26" /></span>
            <h2 id="delete-reward-title" class="mt-4 text-[21px] font-extrabold">„{{ $reward->title }}“ löschen?</h2>
            <p class="mt-2 text-[15px] text-text-2">Die Belohnung verschwindet aus deiner Liste. Dein Guthaben und dein Punkteverlauf bleiben erhalten.</p>
            <form method="POST" action="{{ route('rewards.destroy', $reward) }}" class="mt-6 grid gap-3">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger w-full">Löschen</button>
                <button type="button" class="btn-outline min-h-14 w-full" x-on:click="close()">Abbrechen</button>
            </form>
        </div>
    </x-dialog>
@endif
