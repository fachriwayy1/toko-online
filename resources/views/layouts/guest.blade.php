<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Toko Online') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>[x-cloak] { display: none !important; }</style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface font-shop text-sm text-neutral-900 antialiased">
    @php
        $appName = config('app.name', 'Toko Online');
        $appInitial = mb_strtoupper(mb_substr($appName, 0, 1));
    @endphp

    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <a href="{{ route('catalog.index') }}" class="flex items-center gap-2" aria-label="{{ $appName }}, ke beranda">
            <span class="flex h-9 w-9 items-center justify-center rounded-md bg-brand-600 text-lg font-bold text-white">{{ $appInitial }}</span>
            <span class="text-xl font-bold tracking-tight">{{ $appName }}</span>
        </a>

        <main class="mt-6 w-full max-w-md rounded-lg border border-neutral-200 bg-white p-6 sm:p-8">
            {{ $slot }}
        </main>

        <a href="{{ route('catalog.index') }}" class="mt-6 text-sm text-neutral-500 hover:text-brand-700 hover:underline">
            Kembali ke toko
        </a>
    </div>
</body>
</html>