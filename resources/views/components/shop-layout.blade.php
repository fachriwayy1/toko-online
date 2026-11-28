<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'Toko Online') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100 text-gray-900">
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('catalog.index') }}" class="text-lg font-bold">
                {{ config('app.name', 'Toko Online') }}
            </a>

            <nav class="flex items-center gap-4 text-sm">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900">Panel Admin</a>
                    @else
                        @php
                            $cartCount = auth()->user()->cart?->items()->sum('quantity') ?? 0;
                        @endphp
                        <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-gray-900">
                            Keranjang
                            @if ($cartCount > 0)
                                <span class="ml-1 px-1.5 py-0.5 text-xs rounded-full bg-indigo-600 text-white">{{ $cartCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('orders.index') }}" class="text-gray-600 hover:text-gray-900">Pesanan Saya</a>
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">Akun Saya</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-gray-900">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">Masuk</a>
                    <a href="{{ route('register') }}"
                       class="px-3 py-1.5 bg-gray-800 text-white rounded-md hover:bg-gray-700">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>
    @stack('scripts')
</body>
</html>