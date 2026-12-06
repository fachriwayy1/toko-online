@props(['code', 'title', 'message'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $code }} | {{ config('app.name', 'Toko Online') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen flex-col items-center justify-center bg-surface px-4 py-10 font-shop text-sm text-neutral-900 antialiased">

    {{-- Halaman ini sengaja tidak memakai layout toko dan tidak mengakses database,
         supaya tetap tampil walaupun penyebab errornya ada di database. --}}
    <a href="{{ url('/') }}" class="flex items-center gap-2" aria-label="{{ config('app.name', 'Toko Online') }}, ke beranda">
        <x-brand-mark class="h-9 w-9" />
        <span class="text-xl font-bold tracking-tight">{{ config('app.name', 'Toko Online') }}</span>
    </a>

    <main class="mt-10 w-full max-w-md text-center">
        <p class="text-5xl font-bold text-brand-600">{{ $code }}</p>
        <h1 class="mt-3 text-xl font-bold tracking-tight">{{ $title }}</h1>
        <p class="mt-2 text-neutral-600">{{ $message }}</p>

        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ url('/') }}"
               class="rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
                Ke beranda
            </a>
            <button type="button"
                    onclick="if (history.length > 1) { history.back(); } else { window.location.href = '{{ url('/') }}'; }"
                    class="rounded-lg border border-neutral-300 bg-white px-5 py-2.5 text-sm font-medium text-neutral-700 hover:bg-neutral-50">
                Kembali
            </button>
        </div>
    </main>
</body>
</html>