@php
    $soldOut = $product->stock < 1;
    $isAdmin = auth()->user()?->isAdmin() ?? false;
@endphp

<x-shop-layout :title="$product->name">
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

        {{-- Jejak halaman --}}
        <nav aria-label="Jejak halaman" class="text-sm text-neutral-500">
            <ol class="flex flex-wrap items-center gap-x-2 gap-y-1">
                <li><a href="{{ route('catalog.index') }}" class="hover:text-brand-700 hover:underline">Katalog</a></li>
                <li aria-hidden="true">/</li>
                <li>
                    <a href="{{ route('catalog.index', ['kategori' => $product->category->slug]) }}"
                       class="hover:text-brand-700 hover:underline">{{ $product->category->name }}</a>
                </li>
                <li aria-hidden="true">/</li>
                <li class="text-neutral-900" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>

        {{-- Pesan sukses atau gagal --}}
        @if (session('success'))
            <div role="status" class="mt-4 rounded-lg border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-800">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div role="alert" class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <div class="mt-4 grid gap-6 lg:grid-cols-12">

            {{-- Foto --}}
            <div class="lg:col-span-5">
                <div class="overflow-hidden rounded-lg border border-neutral-200 bg-white">
                    <div class="relative aspect-square bg-neutral-100">
                        @if ($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}"
                                 class="h-full w-full object-cover {{ $soldOut ? 'opacity-50' : '' }}">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-neutral-300">
                                <svg class="h-16 w-16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="16" rx="2" />
                                    <circle cx="9" cy="10" r="1.5" />
                                    <path d="m21 16-5-5-8 8" />
                                </svg>
                            </div>
                        @endif

                        @if ($soldOut)
                            <span class="absolute left-3 top-3 rounded bg-neutral-900 px-2.5 py-1 text-xs font-semibold text-white">
                                Stok habis
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Info dan pembelian --}}
            <div class="space-y-4 lg:col-span-7">
                <div class="rounded-lg border border-neutral-200 bg-white p-5 sm:p-6">
                    <a href="{{ route('catalog.index', ['kategori' => $product->category->slug]) }}"
                       class="text-sm font-medium text-brand-700 hover:underline">{{ $product->category->name }}</a>

                    <h1 class="mt-1 text-xl font-bold leading-snug sm:text-2xl">{{ $product->name }}</h1>

                    <p class="mt-4 text-3xl font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                    @if ($soldOut)
                        <p class="mt-2 text-sm font-medium text-red-600">Stok habis</p>
                    @elseif ($product->stock <= 5)
                        <p class="mt-2 text-sm font-medium text-red-600">Sisa {{ $product->stock }}</p>
                    @else
                        <p class="mt-2 text-sm text-neutral-600">Stok tersedia: {{ $product->stock }}</p>
                    @endif

                    <div class="mt-5 border-t border-neutral-200 pt-5">
                        @guest
                            <a href="{{ route('login') }}"
                               class="inline-block rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
                                Masuk untuk membeli
                            </a>
                            <p class="mt-2 text-xs text-neutral-500">
                                Belum punya akun?
                                <a href="{{ route('register') }}" class="font-medium text-brand-700 hover:underline">Daftar</a>
                            </p>
                        @endguest

                        @auth
                            @if ($isAdmin)
                                <p class="text-sm text-neutral-500">Akun admin tidak dapat berbelanja.</p>
                            @elseif ($soldOut)
                                <button type="button" disabled
                                        class="cursor-not-allowed rounded-lg bg-neutral-200 px-5 py-2.5 text-sm font-semibold text-neutral-500">
                                    Stok habis
                                </button>
                            @else
                                <form method="POST" action="{{ route('cart.store', $product) }}"
                                      class="flex flex-wrap items-end gap-3">
                                    @csrf
                                    <div>
                                        <label for="quantity" class="block text-sm font-medium text-neutral-700">Jumlah</label>
                                        <input id="quantity" type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1"
                                               class="mt-1 w-24 rounded-lg border-neutral-300 text-sm shadow-sm focus:border-brand-600 focus:ring-1 focus:ring-brand-600">
                                    </div>
                                    <button type="submit" formaction="{{ route('checkout.buy-now', $product) }}"
                                            class="rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
                                        Beli Sekarang
                                    </button>
                                    <button type="submit"
                                            class="rounded-lg border border-brand-600 px-5 py-2.5 text-sm font-semibold text-brand-700 hover:bg-brand-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
                                        Tambah ke Keranjang
                                    </button>
                                </form>
                                <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                            @endif
                        @endauth
                    </div>
                </div>

                @if ($product->description)
                    <div class="rounded-lg border border-neutral-200 bg-white p-5 sm:p-6">
                        <h2 class="text-base font-bold">Deskripsi produk</h2>
                        <div class="mt-2 leading-relaxed text-neutral-700">{!! nl2br(e($product->description)) !!}</div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Produk lain --}}
        @if ($related->isNotEmpty())
            <section class="mt-10" aria-labelledby="related-heading">
                <h2 id="related-heading" class="text-lg font-bold">Produk lain di kategori ini</h2>
                <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4">
                    @foreach ($related as $item)
                        <a href="{{ route('catalog.show', $item) }}"
                           class="flex flex-col overflow-hidden rounded-lg border border-neutral-200 bg-white transition-colors hover:border-neutral-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-600">
                            <div class="aspect-square bg-neutral-100">
                                @if ($item->image)
                                    <img src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->name }}" loading="lazy"
                                         class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-neutral-300">
                                        <svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="3" y="4" width="18" height="16" rx="2" />
                                            <circle cx="9" cy="10" r="1.5" />
                                            <path d="m21 16-5-5-8 8" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="p-3">
                                <h3 class="line-clamp-2 min-h-[2.5rem] text-sm font-medium leading-snug">{{ $item->name }}</h3>
                                <p class="mt-1.5 text-base font-bold">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-shop-layout>