<x-layouts.auth title="Neues Passwort">
    <h1 class="text-[28px] font-extrabold tracking-[-0.025em]">Neues Passwort</h1>
    <p class="mt-1 text-[15px] text-text-2">Wähle ein Passwort mit mindestens 8 Zeichen.</p>

    <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-5" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="label">E-Mail-Adresse</label>
            <input id="email" name="email" type="email" autocomplete="username" required
                   value="{{ old('email', $email) }}"
                   class="field @error('email') field-error @enderror"
                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p id="email-error" class="mt-2 text-[14px] font-semibold text-red">{{ $message }}</p>
            @enderror
        </div>

        <div x-data="passwordField">
            <label for="password" class="label">Neues Passwort</label>
            <div class="relative">
                <input id="password" name="password" type="password" :type="visible ? 'text' : 'password'" autocomplete="new-password" required
                       x-model="value" x-effect="$dispatch('pw-change', value)"
                       class="field pr-14 @error('password') field-error @enderror"
                       aria-describedby="password-strength @error('password') password-error @enderror"
                       @error('password') aria-invalid="true" @enderror>
                <button type="button" x-on:click="visible = !visible"
                        class="absolute right-1.5 top-1/2 grid size-11 -translate-y-1/2 place-items-center rounded-xl text-muted hover:text-text"
                        :aria-label="visible ? 'Passwort verbergen' : 'Passwort anzeigen'" aria-label="Passwort anzeigen">
                    <x-icon name="eye" :size="22" x-show="!visible" />
                    <x-icon name="eyeoff" :size="22" x-show="visible" x-cloak />
                </button>
            </div>
            <div class="mt-2.5 grid grid-cols-4 gap-1.5" aria-hidden="true">
                @for ($i = 1; $i <= 4; $i++)
                    <span class="h-1.5 rounded-full bg-surface-2"
                          :class="strength >= {{ $i }} ? (strength <= 1 ? 'bg-red' : (strength === 2 ? 'bg-yellow' : 'bg-green')) : 'bg-surface-2'"></span>
                @endfor
            </div>
            <p id="password-strength" class="mt-1.5 text-[13px] text-muted" aria-live="polite" x-text="strengthLabel ? 'Stärke: ' + strengthLabel : ''"></p>
            @error('password')
                <p id="password-error" class="mt-1 text-[14px] font-semibold text-red">{{ $message }}</p>
            @enderror
        </div>

        <div x-data="{ pwValue: '', confirmValue: '' }" x-on:pw-change.window="pwValue = $event.detail">
            <label for="password_confirmation" class="label">Passwort wiederholen</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                   x-model="confirmValue" class="field" aria-describedby="password-match">
            <p id="password-match" class="mt-2 min-h-5 text-[14px] font-semibold" aria-live="polite">
                <span x-show="confirmValue.length > 0 && confirmValue === pwValue" x-cloak class="text-green-text">✓ Passwörter stimmen überein</span>
                <span x-show="confirmValue.length > 0 && confirmValue !== pwValue" x-cloak class="text-muted">Passwörter stimmen noch nicht überein</span>
            </p>
        </div>

        <button type="submit" class="btn-primary w-full">Passwort speichern</button>
    </form>

    <p class="mt-6 text-center">
        <a href="{{ route('login') }}" class="link inline-flex min-h-11 items-center">Zurück zur Anmeldung</a>
    </p>
</x-layouts.auth>
