@props(['icon' => 'dvd', 'title', 'text' => null])
<div {{ $attributes->merge(['class' => 'card flex flex-col items-center px-6 py-10 text-center']) }}>
    <span class="grid size-14 place-items-center rounded-full bg-orange-tint text-orange-text">
        <x-icon :name="$icon" :size="26" />
    </span>
    <h2 class="mt-4 text-[18px] font-extrabold">{{ $title }}</h2>
    @if ($text)
        <p class="mt-1.5 max-w-sm text-[15px] text-text-2">{{ $text }}</p>
    @endif
    @if (isset($slot) && $slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
