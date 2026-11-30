@props([
    'name',
    'label',
    'autocomplete' => 'current-password',
    'strength' => false,
    'id' => null,
])
@php
    $id ??= $name;
    $hasError = $errors->has($name);
    $describedBy = trim(($strength ? "{$id}-strength " : '').($hasError ? "{$id}-error" : ''));
@endphp
{{-- Password field with show/hide toggle and optional strength meter. --}}
<div x-data="passwordField" {{ $attributes }}>
    <label for="{{ $id }}" class="label">{{ $label }}</label>
    <div class="relative">
        <input id="{{ $id }}" name="{{ $name }}" type="password" :type="visible ? 'text' : 'password'"
               autocomplete="{{ $autocomplete }}" required maxlength="255" x-model="value"
               class="field pr-14 {{ $hasError ? 'field-error' : '' }}"
               @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
               @if ($hasError) aria-invalid="true" @endif>
        <button type="button" x-on:click="visible = !visible"
                class="absolute right-1.5 top-1/2 grid size-11 -translate-y-1/2 place-items-center rounded-xl text-muted hover:text-text"
                :aria-label="visible ? 'Passwort verbergen' : 'Passwort anzeigen'" aria-label="Passwort anzeigen">
            <x-icon name="eye" :size="22" x-show="!visible" />
            <x-icon name="eyeoff" :size="22" x-show="visible" x-cloak />
        </button>
    </div>
    @if ($strength)
        <div class="mt-2.5 grid grid-cols-4 gap-1.5" aria-hidden="true">
            @for ($i = 1; $i <= 4; $i++)
                <span class="h-1.5 rounded-full"
                      :class="strength >= {{ $i }} ? (strength <= 1 ? 'bg-red' : (strength === 2 ? 'bg-yellow' : 'bg-green')) : 'bg-surface-2'"></span>
            @endfor
        </div>
        <p id="{{ $id }}-strength" class="mt-1.5 min-h-5 text-[13px] text-muted" aria-live="polite"
           x-text="strengthLabel ? 'Stärke: ' + strengthLabel : ''"></p>
    @endif
    @error($name)
        <p id="{{ $id }}-error" class="mt-1.5 text-[14px] font-semibold text-red">{{ $message }}</p>
    @enderror
</div>
