@props(['title' => null])
@php
    $user = auth()->user();
    $nav = [
        ['route' => 'today', 'label' => 'Heute', 'short' => 'Heute', 'icon' => 'heute', 'active' => request()->routeIs('today')],
        ['route' => 'timer', 'label' => 'Timer', 'short' => 'Timer', 'icon' => 'timer', 'active' => request()->routeIs('timer', 'sessions.*')],
        ['route' => 'dvds.index', 'label' => 'DVD-Katalog', 'short' => 'DVDs', 'icon' => 'dvd', 'active' => request()->routeIs('dvds.*')],
        ['route' => 'progress', 'label' => 'Fortschritt', 'short' => 'Fortschritt', 'icon' => 'chart', 'active' => request()->routeIs('progress', 'rewards.*')],
    ];
@endphp
<!DOCTYPE html>
<html lang="de">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body class="min-h-dvh bg-bg">
<a href="#main" class="sr-only z-[70] rounded-xl bg-orange px-4 py-3 font-bold text-on-orange focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
    Zum Inhalt springen
</a>

{{-- Tablet rail (md) / Desktop sidebar (xl) --}}
<aside class="fixed inset-y-0 left-0 z-30 hidden w-24 flex-col overflow-y-auto border-r border-line bg-surface md:flex xl:w-[248px]">
    <div class="flex h-24 items-center justify-center xl:justify-start xl:px-6">
        <a href="{{ route('today') }}" class="rounded-2xl" aria-label="Zumbalu – zur Startseite">
            <span class="xl:hidden"><x-logo size="md" :mark-only="true" /></span>
            <span class="hidden xl:inline"><x-logo size="md" /></span>
        </a>
    </div>
    <nav aria-label="Hauptnavigation" class="flex-1 px-2 xl:px-4">
        <ul class="flex flex-col gap-2">
            @foreach ($nav as $item)
                <li>
                    <a href="{{ route($item['route']) }}"
                       @if ($item['active']) aria-current="page" @endif
                       class="flex min-h-[64px] flex-col items-center justify-center gap-1 rounded-2xl px-1 text-[12.5px] font-bold transition-colors xl:min-h-[52px] xl:flex-row xl:justify-start xl:gap-3.5 xl:px-4 xl:text-[16px]
                              {{ $item['active'] ? 'bg-orange-tint text-orange-text' : 'text-text-2 hover:bg-surface-2 hover:text-text' }}">
                        <x-icon :name="$item['icon']" :size="22" />
                        <span class="xl:hidden">{{ $item['short'] }}</span>
                        <span class="hidden xl:inline">{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
    <div class="p-2 pb-5 xl:p-4">
        {{-- Rail: avatar + logout --}}
        <form method="POST" action="{{ route('logout') }}" class="flex flex-col items-center gap-1.5 xl:hidden">
            @csrf
            <a href="{{ route('account.edit') }}" class="grid size-11 place-items-center rounded-full bg-orange-tint font-extrabold text-orange-text hover:brightness-125"
               @if (request()->routeIs('account.*')) aria-current="page" @endif>
                <span aria-hidden="true">{{ $user->initial() }}</span><span class="sr-only">Konto &amp; Passwort</span>
            </a>
            <button type="submit" class="min-h-11 rounded-xl px-2 text-[12.5px] font-bold text-text-2 hover:text-text">Abmelden</button>
        </form>
        {{-- Sidebar: user card --}}
        <div class="hidden rounded-[22px] border border-line bg-bg p-3.5 xl:block">
            <div class="flex items-center gap-3">
                <span class="grid size-11 shrink-0 place-items-center rounded-full bg-orange-tint font-extrabold text-orange-text" aria-hidden="true">{{ $user->initial() }}</span>
                <div class="min-w-0">
                    <p class="truncate text-[15px] font-extrabold">{{ $user->name }}</p>
                    <p class="truncate text-[13px] text-muted">{{ $user->email }}</p>
                </div>
            </div>
            <a href="{{ route('account.edit') }}" class="mt-3 flex min-h-11 items-center justify-center rounded-xl text-[14px] font-bold text-orange-text hover:bg-surface-2"
               @if (request()->routeIs('account.*')) aria-current="page" @endif>Passwort ändern</a>
            <form method="POST" action="{{ route('logout') }}" class="mt-1">
                @csrf
                <button type="submit" class="btn-outline w-full">Abmelden</button>
            </form>
        </div>
        {{-- Legal links live here on tablet/desktop so the content area needs no footer --}}
        <nav aria-label="Rechtliches" class="mt-2 flex flex-col items-center text-[12.5px] text-muted xl:flex-row xl:justify-center xl:gap-4">
            <a href="{{ route('legal.imprint') }}" class="inline-flex min-h-11 items-center px-1 hover:text-text xl:min-h-10">Impressum</a>
            <a href="{{ route('legal.privacy') }}" class="inline-flex min-h-11 items-center px-1 hover:text-text xl:min-h-10">Datenschutz</a>
        </nav>
    </div>
</aside>

{{-- Mobile top bar --}}
<header class="sticky top-0 z-30 flex h-16 items-center justify-between bg-bg/95 px-5 backdrop-blur md:hidden">
    <a href="{{ route('today') }}" class="rounded-xl" aria-label="Zumbalu – zur Startseite">
        <x-logo size="sm" />
    </a>
    <div x-data="{ menu: false }" class="relative" x-on:keydown.escape="menu = false" x-on:click.outside="menu = false">
        <button type="button" x-on:click="menu = !menu" :aria-expanded="menu.toString()" aria-controls="account-menu"
                class="flex h-11 items-center gap-1.5 rounded-full border border-line bg-surface pl-1 pr-2.5">
            <span class="grid size-9 place-items-center rounded-full bg-orange-tint text-[15px] font-extrabold text-orange-text" aria-hidden="true">{{ $user->initial() }}</span>
            <x-icon name="chevD" :size="18" class="text-text-2" />
            <span class="sr-only">Konto-Menü öffnen</span>
        </button>
        <div id="account-menu" x-show="menu" x-cloak x-transition.origin.top.right
             class="absolute right-0 top-[52px] w-64 rounded-[22px] border border-line bg-surface p-3 shadow-[var(--shadow-dialog)]">
            <p class="truncate px-2 text-[15px] font-extrabold">{{ $user->name }}</p>
            <p class="truncate px-2 text-[13px] text-muted">{{ $user->email }}</p>
            <div class="my-3 h-px bg-line-soft"></div>
            <a href="{{ route('account.edit') }}" class="flex min-h-11 items-center gap-2 rounded-xl px-2 text-[15px] font-bold text-text hover:bg-surface-2">
                <x-icon name="lock" :size="18" /> Passwort ändern
            </a>
            <a href="{{ route('legal.imprint') }}" class="flex min-h-11 items-center rounded-xl px-2 text-[15px] text-text-2 hover:bg-surface-2">Impressum</a>
            <a href="{{ route('legal.privacy') }}" class="flex min-h-11 items-center rounded-xl px-2 text-[15px] text-text-2 hover:bg-surface-2">Datenschutz</a>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="btn-outline w-full">
                    <x-icon name="logout" :size="18" /> Abmelden
                </button>
            </form>
        </div>
    </div>
</header>

<main id="main" class="pb-[120px] md:pb-8 md:pl-24 xl:pl-[248px]" tabindex="-1">
    <div class="mx-auto w-full max-w-[1280px] px-5 pt-3 md:px-6 md:pt-8 xl:px-10 xl:pt-9">
        {{ $slot }}
    </div>
    {{-- Mobile only: on tablet/desktop the legal links sit in the side navigation --}}
    <footer class="mx-auto mt-8 flex max-w-[1280px] flex-wrap gap-x-5 gap-y-1 px-5 text-[13px] text-muted md:hidden">
        <a href="{{ route('legal.imprint') }}" class="inline-flex min-h-11 items-center hover:text-text">Impressum</a>
        <a href="{{ route('legal.privacy') }}" class="inline-flex min-h-11 items-center hover:text-text">Datenschutz</a>
    </footer>
</main>

{{-- Mobile bottom navigation --}}
<nav aria-label="Hauptnavigation" class="safe-bottom fixed inset-x-0 bottom-0 z-30 border-t border-line bg-surface pt-2 md:hidden">
    <ul class="grid grid-cols-4">
        @foreach ($nav as $item)
            <li>
                <a href="{{ route($item['route']) }}"
                   @if ($item['active']) aria-current="page" @endif
                   class="flex min-h-[56px] flex-col items-center justify-center gap-1 text-[13px] {{ $item['active'] ? 'font-extrabold text-orange-text' : 'font-semibold text-text-2' }}">
                    <span class="grid h-8 w-16 place-items-center rounded-full {{ $item['active'] ? 'bg-orange-tint' : '' }}">
                        <x-icon :name="$item['icon']" :size="22" />
                    </span>
                    {{ $item['short'] }}
                </a>
            </li>
        @endforeach
    </ul>
</nav>

@include('partials.toasts')
</body>
</html>
