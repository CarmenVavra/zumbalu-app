@if ($video)
    <div class="flex items-center gap-3">
        <x-disc :difficulty="$video->difficulty" :size="44" />
        <div class="min-w-0 flex-1">
            <p class="truncate text-[17px] font-extrabold">{{ $video->title }}</p>
            <p class="truncate text-[14px] text-text-2">{{ $video->dvd_label }}</p>
        </div>
        <x-badge :difficulty="$video->difficulty" />
    </div>
    @if ($video->notes)
        <p class="mt-2.5 text-[15px] italic text-text-2">{{ $video->notes }}</p>
    @endif
@else
    <div class="flex items-center gap-3">
        <x-disc :size="44" />
        <div>
            <p class="text-[17px] font-extrabold">{{ $session->displayTitle() }}</p>
            <p class="text-[14px] text-text-2">Ohne bestimmtes Video – einfach losgrooven</p>
        </div>
    </div>
@endif
