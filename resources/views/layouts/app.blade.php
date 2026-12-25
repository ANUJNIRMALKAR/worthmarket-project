@php
    $site = \App\Data\WmrData::site();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? $site['name'] . ' | ' . $site['tagline'] }}</title>
    <meta name="description" content="{{ $description ?? 'Worth Market Research - SEBI Registered Research Analyst (INH000025841 | BSE Enlistment 7032). Intraday, Positional, Equity, Futures, Options & MCX Commodity Research.' }}">

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-[#F4FAF6] text-slate-900 antialiased selection:bg-[#064E3B] selection:text-white">
    <x-splash-screen />

    <div id="wmr-disclaimer-modal"></div>

    <x-header />

    <main id="main-content">
        {{ $slot }}
    </main>

    <x-footer />

    @stack('scripts')
</body>
</html>
