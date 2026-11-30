<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="Zumbalu – dein Zumba-Begleiter für gute Laune und kleine Schritte.">
<meta name="theme-color" content="#1B1B1B">
<meta name="color-scheme" content="dark">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Zumbalu">
<title>{{ isset($title) && $title ? $title.' · Zumbalu' : 'Zumbalu' }}</title>
<link rel="manifest" href="/manifest.webmanifest">
<link rel="icon" href="/app-icons/favicon.svg" type="image/svg+xml">
<link rel="icon" href="/app-icons/icon-192.png" type="image/png" sizes="192x192">
<link rel="apple-touch-icon" href="/app-icons/apple-touch-icon.png">
@vite(['resources/css/app.css', 'resources/js/app.js'])
