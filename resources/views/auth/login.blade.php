<x-layouts.auth title="Anmelden">
    @php $loginFailed = $errors->has('login'); @endphp
    <h1 class="text-[28px] font-extrabold tracking-[-0.025em]">Anmelden</h1>
    <p class="mt-1 text-[15px] text-text-2">Schön, dass du wieder da bist.</p>

    @if ($loginFailed)
        <div role="alert" class="mt-5 flex gap-3 rounded-2xl border border-red/40 bg-red-tint p-4 text-[15px] text-text">
            <x-icon name="close" :size="20" class="mt-0.5 text-red" />
            <p>{{ $errors->first('login') }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5" novalidate>
        @csrf
        <div>
            <label for="email" class="label">E-Mail-Adresse</label>
            <div class="relative">
                <x-icon name="mail" :size="20" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-muted" />
                <input id="email" name="email" type="email" autocomplete="username" inputmode="email" required autofocus
                       value="{{ old('email') }}"
                       class="field pl-12 {{ $loginFailed || $errors->has('email') ? 'field-error' : '' }}"
                       @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @elseif ($loginFailed) aria-invalid="true" @endif>
            </div>
            @error('email')
                <p id="email-error" class="mt-2 text-[14px] font-semibold text-red">{{ $message }}</p>
            @enderror
        </div>

        <div x-data="passwordField">
            <label for="password" class="label">Passwort</label>
            <div class="relative">
                <x-icon name="lock" :size="20" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-muted" />
                <input id="password" name="password" :type="visible ? 'text' : 'password'" type="password" autocomplete="current-password" required
                       class="field pl-12 pr-14 {{ $loginFailed || $errors->has('password') ? 'field-error' : '' }}"
                       @if ($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @elseif ($loginFailed) aria-invalid="true" aria-describedby="login-hint" @endif>
                <button type="button" x-on:click="visible = !visible"
                        class="absolute right-1.5 top-1/2 grid size-11 -translate-y-1/2 place-items-center rounded-xl text-muted hover:text-text"
                        :aria-label="visible ? 'Passwort verbergen' : 'Passwort anzeigen'" aria-label="Passwort anzeigen" :aria-pressed="visible.toString()">
                    <x-icon name="eye" :size="22" x-show="!visible" />
                    <x-icon name="eyeoff" :size="22" x-show="visible" x-cloak />
                </button>
            </div>
            @error('password')
                <p id="password-error" class="mt-2 text-[14px] font-semibold text-red">{{ $message }}</p>
            @enderror
            @if ($loginFailed)
                <p id="login-hint" class="mt-2 text-[14px] text-text-2">Tippfehler passieren. Du kannst dein Passwort auch <a href="{{ route('password.request') }}" class="link">zurücksetzen</a>.</p>
            @endif
        </div>

        <label class="flex min-h-11 cursor-pointer items-center gap-3 text-[15px]">
            <input type="checkbox" name="remember" value="1" @checked(old('remember', true))
                   class="size-6 shrink-0 cursor-pointer rounded-md accent-orange">
            Angemeldet bleiben
        </label>

        <button type="submit" class="btn-primary w-full">Anmelden</button>
    </form>

    <p class="mt-6 text-center">
        <a href="{{ route('password.request') }}" class="link inline-flex min-h-11 items-center">Passwort vergessen?</a>
    </p>
</x-layouts.auth>
