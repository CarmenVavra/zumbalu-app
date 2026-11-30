@props(['title' => null])
<!DOCTYPE html>
<html lang="de">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body class="min-h-dvh overflow-x-hidden bg-bg">
{{-- Soft decorative circles --}}
<div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
    <div class="absolute -right-24 -top-20 size-[300px] rounded-full bg-orange-tint md:size-[420px]"></div>
    <div class="absolute -bottom-28 -left-28 size-[300px] rounded-full bg-yellow-tint md:size-[380px]"></div>
    <div class="absolute bottom-24 right-10 size-24 rounded-full bg-green-tint opacity-70"></div>
</div>

<main id="main" class="relative flex min-h-dvh flex-col items-center justify-center px-5 py-10">
    <div class="mb-7 flex flex-col items-center text-center">
        <x-logo size="lg" />
        <p class="mt-4 max-w-[300px] text-[16px] text-text-2">Dein Zumba-Begleiter für gute Laune und kleine Schritte.</p>
    </div>
    <div class="w-full max-w-[440px] rounded-[28px] border border-line bg-surface p-6 shadow-[var(--shadow-dialog)] md:p-8">
        {{ $slot }}
    </div>
    <footer class="mt-8 flex gap-5 text-[13px] text-muted">
        <a href="{{ route('legal.imprint') }}" class="inline-flex min-h-11 items-center hover:text-text">Impressum</a>
        <a href="{{ route('legal.privacy') }}" class="inline-flex min-h-11 items-center hover:text-text">Datenschutz</a>
    </footer>
</main>

@include('partials.toasts')
</body>
</html>
