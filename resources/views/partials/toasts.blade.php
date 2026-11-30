@php
    $initialToasts = [];
    if (session('status')) {
        $initialToasts[] = ['type' => 'success', 'message' => session('status')];
    }
    if (session('error')) {
        $initialToasts[] = ['type' => 'error', 'message' => session('error')];
    }
@endphp
<div x-data="toasts(@js($initialToasts))"
     x-on:toast.window="push($event.detail)"
     class="pointer-events-none fixed inset-x-0 top-3 z-[60] flex flex-col items-center gap-2 px-4 md:top-6"
     aria-live="polite" role="status">
    <template x-for="toast in items" :key="toast.id">
        <div class="pointer-events-auto flex w-full max-w-md items-start gap-3 rounded-2xl border px-4 py-3 text-[15px] font-semibold shadow-[var(--shadow-dialog)]"
             :class="toast.type === 'error' ? 'border-red/40 bg-red-tint text-text' : 'border-green/40 bg-green-tint text-text'"
             x-transition.opacity>
            <span class="mt-0.5" :class="toast.type === 'error' ? 'text-red' : 'text-green-text'" aria-hidden="true">
                <x-icon name="check" :size="20" x-show="toast.type !== 'error'" />
                <x-icon name="close" :size="20" x-show="toast.type === 'error'" />
            </span>
            <p class="flex-1" x-text="toast.message"></p>
            <button type="button" class="-m-2 grid size-11 shrink-0 place-items-center rounded-full text-muted hover:text-text"
                    x-on:click="remove(toast.id)" aria-label="Hinweis schließen">
                <x-icon name="close" :size="18" />
            </button>
        </div>
    </template>
</div>
