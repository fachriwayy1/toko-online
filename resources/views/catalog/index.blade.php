@php
    $activeCategory = $categories->firstWhere('slug', request('kategori'));
    $hasFilter = request()->filled('q') || request()->filled('kategori');

    $chip = 'whitespace-nowrap rounded-full border px-4 py-1.5 text-sm font-medium transition-colors';
    $chipOn = 'border-brand-600 bg-brand-600 text-white';
    $chipOff = 'border-neutral-300 bg-white text-neutral-700 hover:border-neutral-400';
@endphp

<x-shop-layout :title="$activeCategory ? $activeCategory->name : 'Katalog produk'">
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

        {{-- Judul dan jumlah hasil --}}
        <div class="flex flex-wrap items-end justify-between gap-2">
            <div>
                <h1 class="text-xl font-bold tracking-tight sm:text-2xl">
                    @if (request()->filled('q'))
                        Hasil untuk “{{ request('q') }}”
                    @elseif ($activeCategory)
                        {{ $activeCategory->name }}
                    @else
                        Semua produk
                    @endif
                </h1>
                <p class="mt-1 text-sm text-neutral-500">
                    {{ $products->total() }} produk
                    @if (request()->filled('q') && $activeCategory)
                        di kategori {{ $activeCategory->name }}
                    @endif
                </p>
            </div>

            @if ($hasFilter)
                <a href="{{ route('catalog.index') }}"
                   class="text-sm font-medium text-brand-700 hover:underline">Hapus filter</a>
            @endif
        </div>

        {{-- Kategori --}}
        <nav class="-mx-4 mt-4 overflow-x-auto px-4 sm:mx-0 sm:px-0" aria-label="Kategori">
            <div class="flex gap-2 pb-1 sm:flex-wrap">
                <a href="{{ route('catalog.index', array_filter(['q' => request('q')])) }}"
                   class="{{ $chip }} {{ request()->filled('kategori') ? $chipOff : $chipOn }}"
                   @if (! request()->filled('kategori')) aria-current="page" @endif>
                    Semua
                </a>
                @foreach ($categories as $category)
                    @php $isActive = request('kategori') === $category->slug; @endphp
                    <a href="{{ route('catalog.index', array_filter(['q' => request('q'), 'kategori' => $category->slug])) }}"
                       class="{{ $chip }} {{ $isActive ? $chipOn : $chipOff }}"
                       @if ($isActive) aria-current="page" @endif>
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </nav>

        {{-- Daftar produk --}}
        <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4 xl:grid-cols-5">
            @forelse ($products as $product)
                @php $soldOut = $product->stock < 1; @endphp

                <a href="{{ route('catalog.show', $product) }}"
                   class="group flex flex-col overflow-hidden rounded-lg border border-neutral-200 bg-white transition-colors hover:border-neutral-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-brand-600">

                    <div class="relative aspect-square bg-neutral-100">
                        @if ($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" loading="lazy"
                                 class="h-full w-full object-cover {{ $soldOut ? 'opacity-50' : '' }}">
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

                        @if ($soldOut)
                            <span class="absolute left-2 top-2 rounded bg-neutral-900 px-2 py-0.5 text-xs font-semibold text-white">
                                Stok habis
                            </span>
                        @endif
                    </div>

                    <div class="flex flex-1 flex-col p-3">
                        <h2 class="line-clamp-2 min-h-[2.5rem] text-sm font-medium leading-snug">{{ $product->name }}</h2>
                        <p class="mt-1.5 text-base font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <p class="mt-1 truncate text-xs text-neutral-500">{{ $product->category->name }}</p>
                        @if (! $soldOut && $product->stock <= 5)
                            <p class="mt-1 text-xs font-medium text-red-600">Sisa {{ $product->stock }}</p>
                        @endif
                    </div>
                </a>
            @empty
                <div class="col-span-full rounded-lg border border-neutral-200 bg-white px-6 py-14 text-center">
                    @if ($hasFilter)
                        <p class="text-base font-semibold">Produk tidak ditemukan</p>
                        <p class="mx-auto mt-1 max-w-sm text-sm text-neutral-500">
                            Coba kata kunci lain atau pilih kategori yang berbeda.
                        </p>
                        <a href="{{ route('catalog.index') }}"
                           class="mt-4 inline-block rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">
                            Lihat semua produk
                        </a>
                    @else
                        <p class="text-base font-semibold">Belum ada produk</p>
                        <p class="mx-auto mt-1 max-w-sm text-sm text-neutral-500">Produk akan tampil di sini setelah ditambahkan.</p>
                    @endif
                </div>
            @endforelse
        </div>

        <div class="mt-8">{{ $products->links() }}</div>
    </div>
</x-shop-layout>