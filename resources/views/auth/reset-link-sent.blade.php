<x-layouts.auth title="Link gesendet">
    <h1 class="text-[28px] font-extrabold tracking-[-0.025em]">Schau in dein Postfach</h1>

    <div role="status" class="mt-5 flex gap-3 rounded-2xl border border-green/40 bg-green-tint p-4 text-[15px] text-text">
        <x-icon name="check" :size="20" class="mt-0.5 text-green-text" />
        <p>Falls ein Konto existiert, haben wir dir einen Link gesendet.</p>
    </div>

    <p class="mt-4 text-[15px] text-text-2">
        Nichts angekommen? Schau auch im Spam-Ordner nach. Der Link ist 60 Min. gültig.
    </p>

    <form method="POST" action="{{ route('password.email') }}" class="mt-6" x-data="cooldown({{ (int) $cooldown }})">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">
        <button type="submit" class="btn-outline min-h-14 w-full" :disabled="left > 0" @disabled($cooldown > 0)>
            <span x-show="left > 0">Erneut senden in <span class="tabular" x-text="label">{{ intdiv($cooldown, 60) }}:{{ str_pad((string) ($cooldown % 60), 2, '0', STR_PAD_LEFT) }}</span></span>
            <span x-show="left === 0" x-cloak>Erneut senden</span>
        </button>
    </form>

    <p class="mt-6 text-center">
        <a href="{{ route('login') }}" class="link inline-flex min-h-11 items-center">Zurück zur Anmeldung</a>
    </p>
</x-layouts.auth>
