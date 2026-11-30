<x-layouts.auth title="Passwort zurücksetzen">
    <h1 class="text-[28px] font-extrabold tracking-[-0.025em]">Passwort zurücksetzen</h1>
    <p class="mt-1 text-[15px] text-text-2">Gib deine E-Mail-Adresse ein – wir schicken dir einen Link für ein neues Passwort.</p>

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5" novalidate>
        @csrf
        <div>
            <label for="email" class="label">E-Mail-Adresse</label>
            <div class="relative">
                <x-icon name="mail" :size="20" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-muted" />
                <input id="email" name="email" type="email" autocomplete="email" inputmode="email" required autofocus
                       value="{{ old('email') }}"
                       class="field pl-12 @error('email') field-error @enderror"
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            </div>
            @error('email')
                <p id="email-error" class="mt-2 text-[14px] font-semibold text-red">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-primary w-full">Link zum Zurücksetzen senden</button>
    </form>

    <p class="mt-6 text-center">
        <a href="{{ route('login') }}" class="link inline-flex min-h-11 items-center">Zurück zur Anmeldung</a>
    </p>
</x-layouts.auth>
