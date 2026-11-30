@props(['title' => null])
<!DOCTYPE html>
<html lang="de">
<head>
    @include('partials.head', ['title' => $title])
</head>
<body class="min-h-dvh bg-bg">
<header class="mx-auto flex max-w-3xl items-center justify-between px-5 py-5 md:px-8">
    <a href="{{ auth()->check() ? route('today') : route('login') }}" class="rounded-xl" aria-label="Zumbalu – zurück zur App">
        <x-logo size="sm" />
    </a>
    <a href="{{ auth()->check() ? route('today') : route('login') }}" class="btn-outline min-h-11">Zurück zur App</a>
</header>
<main id="main" class="mx-auto max-w-3xl px-5 pb-16 md:px-8
             [&_h2]:mt-8 [&_h2]:text-[19px] [&_h2]:font-extrabold
             [&_p]:mt-3 [&_p]:text-[16px] [&_p]:leading-relaxed [&_p]:text-text-2
             [&_ul]:mt-3 [&_ul]:list-disc [&_ul]:space-y-2 [&_ul]:pl-5 [&_ul]:text-[16px] [&_ul]:text-text-2">
    {{ $slot }}
</main>
</body>
</html>
