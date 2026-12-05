@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin() ?? false;
    $appName = config('app.name', 'Toko Online');

    // Menu samping: [nama, route, pola route aktif, ikon]
    $nav = [
        ['Kategori', 'admin.categories.index', 'admin.categories.*',
            '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>'],
        ['Produk', 'admin.products.index', 'admin.products.*',
            '<path d="M21 8 12 3 3 8v8l9 5 9-5V8Z"/><path d="m3 8 9 5 9-5M12 13v8"/>'],
        ['Pesanan', 'admin.orders.index', 'admin.orders.*',
            '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4h6v3H9zM9 12h6M9 16h4"/>'],
        ['Laporan', 'admin.reports.sales', 'admin.reports.*',
            '<path d="M5 20V11M12 20V4M19 20v-6"/>'],
    ];

    // Tombol kembali: bisa diberikan lewat atribut back dan back-label,
    // atau ditentukan otomatis untuk halaman tambah, ubah, dan detail.
    $back = $attributes->get('back');
    $backLabel = $attributes->get('back-label');

    if (! $back) {
        $currentRoute = request()->route()?->getName();

        if ($currentRoute && preg_match('/^admin\.(categories|products|orders)\.(create|edit|show)$/', $currentRoute, $m)) {
            $back = route('admin.'.$m[1].'.index');
            $backLabel = ['categories' => 'Kategori', 'products' => 'Produk', 'orders' => 'Pesanan'][$m[1]];
        }
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin | {{ $appName }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        [x-cloak] { display: none !important; }

        /* Menu samping: tertutup di HP, selalu terbuka di layar lebar */
        @media (max-width: 1023.98px) {
            #admin-sidebar { transform: translateX(-100%); transition: transform .2s ease; }
            #admin-sidebar.is-open { transform: translateX(0); }
        }
        @media (prefers-reduced-motion: reduce) {
            #admin-sidebar { transition: none; }
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-shop text-sm text-neutral-900 antialiased">
    <div x-data="{ sidebar: false }" @keydown.escape.window="sidebar = false" class="min-h-screen lg:flex">

        {{-- Tirai gelap di belakang menu (HP) --}}
        <div x-show="sidebar" x-cloak x-transition.opacity @click="sidebar = false"
             class="fixed inset-0 z-40 bg-neutral-900/40 lg:hidden" aria-hidden="true"></div>

        {{-- Menu samping --}}
        <aside id="admin-sidebar" :class="{ 'is-open': sidebar }"
               class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-neutral-200 bg-white lg:sticky lg:inset-y-auto lg:left-auto lg:top-0 lg:h-screen lg:shrink-0">

            <div class="flex h-16 shrink-0 items-center justify-between border-b border-neutral-200 px-4">
                <a href="{{ route($isAdmin ? 'admin.dashboard' : 'catalog.index') }}" class="flex items-center gap-2"
                   aria-label="{{ $appName }}">
                    <x-brand-mark class="h-8 w-8 shrink-0" />
                    <span class="font-bold tracking-tight">{{ $appName }}</span>
                    <span class="rounded bg-neutral-100 px-1.5 py-0.5 text-xs font-medium text-neutral-600">Admin</span>
                </a>
                <button type="button" @click="sidebar = false" aria-label="Tutup menu"
                        class="flex h-9 w-9 items-center justify-center rounded-lg text-neutral-500 hover:bg-neutral-100 lg:hidden">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
                </button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto p-3" aria-label="Menu admin">
                @if ($isAdmin)
                    @foreach ($nav as [$label, $target, $pattern, $icon])
                        @php $active = request()->routeIs($pattern); @endphp
                        <a href="{{ route($target) }}" @if ($active) aria-current="page" @endif
                           class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ $active ? 'bg-brand-50 text-brand-700' : 'text-neutral-700 hover:bg-neutral-100' }}">
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icon !!}</svg>
                            {{ $label }}
                        </a>
                    @endforeach
                @endif
            </nav>

            <div class="shrink-0 space-y-1 border-t border-neutral-200 p-3">
                <a href="{{ route('catalog.index') }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-neutral-700 hover:bg-neutral-100">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 9 5.5 4h13L20 9M4 9v11h16V9M4 9h16M9 20v-6h6v6" />
                    </svg>
                    Lihat toko
                </a>
                @php $profileActive = request()->routeIs('profile.*'); @endphp
                <a href="{{ route('profile.edit') }}" @if ($profileActive) aria-current="page" @endif
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ $profileActive ? 'bg-brand-50 text-brand-700' : 'text-neutral-700 hover:bg-neutral-100' }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="8" r="4" /><path d="M4 20c0-4 3.6-6 8-6s8 2 8 6" />
                    </svg>
                    Profil
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-red-600 hover:bg-neutral-100">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h4M16 8l4 4-4 4M20 12H9" />
                        </svg>
                        Keluar
                    </button>
                </form>
                <div class="px-3 pt-2">
                    <p class="truncate text-xs font-medium">{{ $user->name }}</p>
                    <p class="truncate text-xs text-neutral-500">{{ $user->email }}</p>
                </div>
            </div>
        </aside>

        {{-- Konten --}}
        <div class="flex min-w-0 flex-1 flex-col">

            {{-- Bilah atas (HP) --}}
            <header class="sticky top-0 z-30 flex h-14 items-center gap-3 border-b border-neutral-200 bg-white px-4 lg:hidden">
                <button type="button" @click="sidebar = true" :aria-expanded="sidebar" aria-label="Buka menu"
                        class="-ml-2 flex h-10 w-10 items-center justify-center rounded-lg text-neutral-700 hover:bg-neutral-100">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>
                <x-brand-mark class="h-7 w-7 shrink-0" />
                <span class="font-bold tracking-tight">{{ $appName }}</span>
            </header>

            <main class="min-w-0 flex-1 px-4 py-6 lg:px-8">
                @if ($back)
                    <a href="{{ $back }}"
                       class="mb-3 inline-flex items-center gap-1 text-sm font-medium text-brand-700 hover:underline">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12.7 5.3a1 1 0 0 1 0 1.4L9.4 10l3.3 3.3a1 1 0 0 1-1.4 1.4l-4-4a1 1 0 0 1 0-1.4l4-4a1 1 0 0 1 1.4 0Z" clip-rule="evenodd" />
                        </svg>
                        {{ $backLabel ? 'Kembali ke '.$backLabel : 'Kembali' }}
                    </a>
                @endif

                @isset($header)
                    <div class="mb-2">{{ $header }}</div>
                @endisset

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>