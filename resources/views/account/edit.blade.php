<x-layouts.app title="Konto">
    <h1 class="h1">Konto</h1>
    <p class="mt-2 text-[16px] text-text-2">Deine Anmeldedaten – hier kannst du dein Passwort ändern.</p>

    <div class="mt-6 grid items-start gap-4 xl:grid-cols-[1fr_1.3fr] xl:gap-6">
        <section class="card p-5 md:p-6" aria-labelledby="profile-title">
            <h2 id="profile-title" class="text-[17px] font-extrabold">Angemeldet als</h2>
            <div class="mt-4 flex items-center gap-3.5">
                <span class="grid size-14 shrink-0 place-items-center rounded-full bg-orange-tint text-[22px] font-extrabold text-orange-text" aria-hidden="true">{{ $user->initial() }}</span>
                <div class="min-w-0">
                    <p class="truncate text-[17px] font-extrabold">{{ $user->name }}</p>
                    <p class="truncate text-[15px] text-text-2">{{ $user->email }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-5">
                @csrf
                <button type="submit" class="btn-outline min-h-12 w-full">
                    <x-icon name="logout" :size="18" /> Abmelden
                </button>
            </form>
        </section>

        <section class="card p-5 md:p-6" aria-labelledby="password-title">
            <h2 id="password-title" class="text-[17px] font-extrabold">Passwort ändern</h2>
            <p class="mt-1 text-[14px] text-text-2">Mindestens 8 Zeichen. Danach bleibst du auf diesem Gerät angemeldet.</p>

            <form method="POST" action="{{ route('account.password') }}" class="mt-5 space-y-4" novalidate>
                @csrf
                @method('PUT')
                {{-- Hidden username helps password managers to update the right entry. --}}
                <input type="email" name="username" value="{{ $user->email }}" autocomplete="username" class="sr-only" tabindex="-1" aria-hidden="true" readonly>

                <x-password-input name="current_password" label="Aktuelles Passwort" autocomplete="current-password" />
                <x-password-input name="password" label="Neues Passwort" autocomplete="new-password" :strength="true" />
                <x-password-input name="password_confirmation" label="Neues Passwort wiederholen" autocomplete="new-password" />

                <button type="submit" class="btn-primary w-full text-[17px]">Passwort speichern</button>
            </form>
        </section>
    </div>
</x-layouts.app>
