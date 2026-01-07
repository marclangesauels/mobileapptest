<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Sauels Mobile Platform' }}</title>

    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-50 text-slate-900 antialiased nativephp-safe-area">

<native:top-bar title="{{ $title ?? config('app.name') }}" subtitle="{{ $subtitle ?? '' }}" :show-navigation-icon="false">
</native:top-bar>
<native:bottom-nav label-visibility="labeled">
    <native:bottom-nav-item
        id="home"
        icon="home"
        label="Home"
        :url="route('home')"
        :active="request()->routeIs('home')"
    />
</native:bottom-nav>
{{ $slot }}
@vite('resources/js/app.js')
</body>

</html>
