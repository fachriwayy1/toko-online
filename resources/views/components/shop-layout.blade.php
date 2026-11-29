<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'Toko Online') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>[x-cloak] { display: none !important; }</style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-surface font-shop text-sm text-neutral-900 antialiased">
    @php
        $user = auth()->user();
        $isAdmin = $user?->isAdmin() ?? false;
        $cartCount = ($user && ! $isAdmin) ? ($user->cart?->items()->sum('quantity') ?? 0) : 0;
        $appName = config('app.name', 'Toko Online');
        $appInitial = mb_strtoupper(mb_substr($appName, 0, 1));
    @endphp

    <a href="#konten"
       class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-white focus:px-3 focus:py-2 focus:text-sm focus:font-medium focus:shadow">
        Lewati ke konten
    </a>

    <header class="sticky top-0 z-40 border-b border-neutral-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center gap-3 sm:gap-6">

                {{-- Logo --}}
                <a href="{{ route('catalog.index') }}" class="flex shrink-0 items-center gap-2" aria-label="{{ $appName }}, ke beranda">
                    <span class="flex h-8 w-8 items-center justify-center rounded-md bg-brand-600 text-base font-bold text-white">{{ $appInitial }}</span>
                    <span class="hidden text-lg font-bold tracking-tight sm:block">{{ $appName }}</span>
                </a>

                {{-- Pencarian (layar lebar) --}}
                <form method="GET" action="{{ route('catalog.index') }}" role="search"
                      class="relative hidden max-w-2xl flex-1 md:block">
                    <label for="search-desktop" class="sr-only">Cari produk</label>
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-neutral-400"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" />
                    </svg>
                    <input id="search-desktop" type="search" name="q" value="{{ request('q') }}"
                           placeholder="Cari produk" maxlength="100"
                           class="h-10 w-full rounded-lg border-neutral-300 bg-white pl-10 pr-3 text-sm placeholder:text-neutral-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600">
                </form>

                {{-- Aksi kanan --}}
                <div class="ml-auto flex items-center gap-1 sm:gap-2">

                    @unless ($isAdmin)
                        <a href="{{ route('cart.index') }}"
                           class="relative flex h-10 w-10 items-center justify-center rounded-lg text-neutral-700 hover:bg-neutral-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-600"
                           aria-label="Keranjang{{ $cartCount > 0 ? ', '.$cartCount.' barang' : '' }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 4h2l2.2 10.4a1 1 0 0 0 1 .8h8.6a1 1 0 0 0 1-.8L19 8H6.2" />
                                <circle cx="9" cy="19" r="1.3" /><circle cx="17" cy="19" r="1.3" />
                            </svg>
                            @if ($cartCount > 0)
                                <span class="absolute right-0.5 top-0.5 flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-brand-600 px-1 text-[10px] font-semibold leading-none text-white">
                                    {{ $cartCount > 99 ? '99+' : $cartCount }}
                                </span>
                            @endif
                        </a>
                    @endunless

                    @guest
                        <a href="{{ route('login') }}"
                           class="rounded-lg border border-brand-600 px-3.5 py-2 text-sm font-semibold text-brand-700 hover:bg-brand-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="rounded-lg bg-brand-600 px-3.5 py-2 text-sm font-semibold text-white hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
                            Daftar
                        </a>
                    @endguest

                    @auth
                        <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                            <button type="button" @click="open = ! open" :aria-expanded="open" aria-haspopup="menu"
                                    class="flex h-10 items-center gap-2 rounded-lg px-1.5 hover:bg-neutral-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-600 sm:px-2">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-50 text-sm font-semibold text-brand-700">
                                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                                </span>
                                <span class="hidden max-w-[9rem] truncate text-sm font-medium sm:block">{{ $user->name }}</span>
                                <svg class="hidden h-4 w-4 text-neutral-500 sm:block" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.3 7.3a1 1 0 0 1 1.4 0L10 10.6l3.3-3.3a1 1 0 1 1 1.4 1.4l-4 4a1 1 0 0 1-1.4 0l-4-4a1 1 0 0 1 0-1.4Z" clip-rule="evenodd" />
                                </svg>
                            </button>

                            <div x-show="open" x-cloak x-transition.opacity role="menu"
                                 class="absolute right-0 mt-2 w-56 rounded-lg border border-neutral-200 bg-white py-1 shadow-lg">
                                <div class="border-b border-neutral-100 px-4 py-2.5">
                                    <p class="truncate text-sm font-semibold">{{ $user->name }}</p>
                                    <p class="truncate text-xs text-neutral-500">{{ $user->email }}</p>
                                </div>

                                @if ($isAdmin)
                                    <a href="{{ route('admin.dashboard') }}" role="menuitem"
                                       class="block px-4 py-2 text-sm hover:bg-neutral-50">Panel admin</a>
                                @else
                                    <a href="{{ route('orders.index') }}" role="menuitem"
                                       class="block px-4 py-2 text-sm hover:bg-neutral-50">Pesanan saya</a>
                                @endif

                                <a href="{{ route('profile.edit') }}" role="menuitem"
                                   class="block px-4 py-2 text-sm hover:bg-neutral-50">Profil</a>

                                <form method="POST" action="{{ route('logout') }}" class="border-t border-neutral-100">
                                    @csrf
                                    <button type="submit" role="menuitem"
                                            class="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-neutral-50">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>

            {{-- Pencarian (layar kecil) --}}
            <form method="GET" action="{{ route('catalog.index') }}" role="search" class="relative pb-3 md:hidden">
                <label for="search-mobile" class="sr-only">Cari produk</label>
                <svg class="pointer-events-none absolute left-3 top-[1.3rem] h-4 w-4 -translate-y-1/2 text-neutral-400"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" />
                </svg>
                <input id="search-mobile" type="search" name="q" value="{{ request('q') }}"
                       placeholder="Cari produk" maxlength="100"
                       class="h-10 w-full rounded-lg border-neutral-300 bg-white pl-10 pr-3 text-sm placeholder:text-neutral-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600">
            </form>
        </div>
    </header>

    <main id="konten" class="flex-1">
        {{ $slot }}
    </main>

    <footer class="mt-16 border-t border-neutral-200 bg-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:grid-cols-3 sm:px-6 lg:px-8">
            <div>
                <p class="text-base font-bold">{{ $appName }}</p>
                <p class="mt-2 max-w-xs text-sm text-neutral-600">
                    Alat tulis, elektronik, dan perlengkapan rumah dalam satu tempat.
                </p>
            </div>

            <nav aria-label="Belanja">
                <p class="text-sm font-semibold">Belanja</p>
                <ul class="mt-3 space-y-2 text-sm text-neutral-600">
                    <li><a href="{{ route('catalog.index') }}" class="hover:text-brand-700">Katalog produk</a></li>
                    @if ($user && ! $isAdmin)
                        <li><a href="{{ route('cart.index') }}" class="hover:text-brand-700">Keranjang</a></li>
                        <li><a href="{{ route('orders.index') }}" class="hover:text-brand-700">Pesanan saya</a></li>
                    @endif
                </ul>
            </nav>

            <div>
                <p class="text-sm font-semibold">Pembayaran</p>
                <p class="mt-3 max-w-xs text-sm text-neutral-600">
                    Transaksi diproses lewat Midtrans dalam mode sandbox, jadi tidak ada uang sungguhan yang berpindah.
                </p>
            </div>
        </div>

        <div class="border-t border-neutral-100">
            <p class="mx-auto max-w-7xl px-4 py-4 text-xs text-neutral-500 sm:px-6 lg:px-8">
                &copy; {{ date('Y') }} {{ $appName }}. Projek akhir Pemrograman Web 2.
            </p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>