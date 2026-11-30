@props(['bars' => 1, 'active' => false])
<span class="flex h-6 items-end gap-[3px]" aria-hidden="true">
    @foreach ([45, 70, 100] as $i => $height)
        <span class="block w-[5px] rounded-full {{ $i < $bars ? ($active ? 'bg-orange' : 'bg-text-2') : 'bg-surface-2' }}"
              style="height: {{ $height }}%"></span>
    @endforeach
</span>
