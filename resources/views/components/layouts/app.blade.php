@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'canonical' => null,
    'footer' => true,
    'noindex' => false,
])

@php
    $siteName = $site['site_name'] ?? 'ДевМитап';
    $pageTitle = $title ? "{$title} — {$siteName}" : "{$siteName} — ".($site['site_tagline'] ?? '');
    $pageDescription = $description ?: ($site['site_description'] ?? '');
    $canonicalUrl = $canonical ?: url()->current();
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($pageDescription), 160) }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    @if ($noindex)
        <meta name="robots" content="noindex, nofollow">
    @endif

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($pageDescription), 200) }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:locale" content="ru_RU">
    @if ($image)
        <meta property="og:image" content="{{ $image }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">

    {{ $head ?? '' }}

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2">К содержимому</a>

    <x-site-header />

    <main id="main">
        {{ $slot }}
    </main>

    @if ($footer)
        <x-site-footer />
    @endif

    <x-video-modal />

    @livewireScripts
</body>
</html>
