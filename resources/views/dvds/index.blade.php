<x-layouts.app title="DVD-Katalog">
    @php
        $query = array_filter(['q' => $search, 'difficulty' => $difficulty?->value, 'sort' => $sort !== 'recent' ? $sort : null]);
        $indexUrl = route('dvds.index', $query);
    @endphp

    <div data-catalog>
    <div class="flex items-center justify-between gap-4">
        <h1 class="h1">DVD-Katalog</h1>
        <div class="flex items-center gap-3">
            <form method="GET" action="{{ route('dvds.index') }}" role="search" class="relative hidden md:block">
                @if ($difficulty) <input type="hidden" name="difficulty" value="{{ $difficulty->value }}"> @endif
                @if ($sort !== 'recent') <input type="hidden" name="sort" value="{{ $sort }}"> @endif
                <label for="search-wide" class="sr-only">Video suchen</label>
                <x-icon name="search" :size="20" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-muted" />
                <input id="search-wide" type="search" name="q" value="{{ $search }}" placeholder="Video suchen …" class="field min-h-[50px] w-[210px] pl-12 xl:w-[280px]">
            </form>
            <a href="{{ route('dvds.create', $query) }}" class="grid size-12 place-items-center rounded-full bg-orange text-on-orange shadow-[var(--shadow-primary)] hover:bg-orange-hover xl:hidden" aria-label="Video hinzufügen">
                <x-icon name="plus" :size="24" :stroke="2.5" />
            </a>
            <a href="{{ route('dvds.create', $query) }}" class="btn-primary hidden min-h-[50px] xl:inline-flex">
                <x-icon name="plus" :size="20" /> Video hinzufügen
            </a>
        </div>
    </div>

    {{-- Mobile search --}}
    <form method="GET" action="{{ route('dvds.index') }}" role="search" class="relative mt-4 md:hidden">
        @if ($difficulty) <input type="hidden" name="difficulty" value="{{ $difficulty->value }}"> @endif
        @if ($sort !== 'recent') <input type="hidden" name="sort" value="{{ $sort }}"> @endif
        <label for="search-mobile" class="sr-only">Video suchen</label>
        <x-icon name="search" :size="20" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-muted" />
        <input id="search-mobile" type="search" name="q" value="{{ $search }}" placeholder="Video suchen …" class="field min-h-12 rounded-full pl-12">
    </form>

    {{-- Filter chips --}}
    {{-- Phones: short labels in one row that fits the screen (no scrollbar); full labels from md. --}}
    <nav data-catalog-chips aria-label="Nach Schwierigkeit filtern" class="mt-4">
        <ul class="flex flex-wrap gap-2 md:gap-2.5">
            <li class="flex-auto md:flex-none">
                <a href="{{ route('dvds.index', array_filter(['q' => $search, 'sort' => $query['sort'] ?? null])) }}"
                   data-catalog-filter class="chip w-full whitespace-nowrap px-3 md:px-4 {{ $difficulty ? '' : 'chip-active' }}" @if (! $difficulty) aria-current="true" @endif>
                    Alle ({{ $totalCount }})
                </a>
            </li>
            @foreach ($difficulties as $option)
                @php $active = $difficulty === $option; @endphp
                <li class="flex-auto md:flex-none">
                    <a href="{{ route('dvds.index', array_filter(['q' => $search, 'difficulty' => $option->value, 'sort' => $query['sort'] ?? null])) }}"
                       data-catalog-filter class="chip w-full whitespace-nowrap px-3 md:px-4 {{ $active ? 'chip-active' : '' }}" @if ($active) aria-current="true" @endif>
                        <span class="md:hidden">{{ $option->shortLabel() }}</span><span class="hidden md:inline">{{ $option->label() }}</span> <span class="sr-only">({{ (int) ($counts[$option->value] ?? 0) }})</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    {{-- Count + sort --}}
    <div class="mt-4 flex items-center justify-between gap-3">
        <p class="text-[15px] text-text-2" aria-live="polite">{{ $videos->count() }} {{ $videos->count() === 1 ? 'Video' : 'Videos' }}</p>
        <form method="GET" action="{{ route('dvds.index') }}" class="flex items-center gap-2">
            @if ($search) <input type="hidden" name="q" value="{{ $search }}"> @endif
            @if ($difficulty) <input type="hidden" name="difficulty" value="{{ $difficulty->value }}"> @endif
            <label for="sort" class="sr-only">Sortieren nach</label>
            <div class="relative">
                <select id="sort" name="sort" x-data x-on:change="$el.form.submit()"
                        class="min-h-11 cursor-pointer appearance-none rounded-xl bg-transparent py-2 pl-2 pr-8 text-right text-[15px] font-extrabold text-text focus:outline-none">
                    @foreach ($sorts as $value => $label)
                        <option value="{{ $value }}" @selected($sort === $value) class="bg-surface">{{ $label }}</option>
                    @endforeach
                </select>
                <x-icon name="chevD" :size="18" class="pointer-events-none absolute right-1 top-1/2 -translate-y-1/2" />
            </div>
            <noscript><button type="submit" class="btn-outline">Sortieren</button></noscript>
        </form>
    </div>

    {{-- Grid --}}
    @if ($videos->isEmpty())
        @if ($totalCount === 0)
            <x-empty-state class="mt-4" icon="dvd" title="Noch keine Videos" text="Leg dein erstes Video an – eine DVD, ein Track, fertig.">
                <a href="{{ route('dvds.create') }}" class="btn-primary"><x-icon name="plus" :size="20" /> Video hinzufügen</a>
            </x-empty-state>
        @else
            <x-empty-state class="mt-4" icon="search" title="Nichts gefunden" text="Probier einen anderen Suchbegriff oder Filter.">
                <a href="{{ route('dvds.index') }}" class="btn-outline min-h-12">Filter zurücksetzen</a>
            </x-empty-state>
        @endif
    @else
        <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-2 md:gap-4 xl:grid-cols-3">
            @foreach ($videos as $video)
                <x-dvd-card :video="$video" />
            @endforeach
        </div>
    @endif

    </div>

    {{-- Create / edit drawer --}}
    @if ($editing)
        @include('dvds.partials.form', ['video' => $editing, 'closeUrl' => $indexUrl])
    @endif
</x-layouts.app>
