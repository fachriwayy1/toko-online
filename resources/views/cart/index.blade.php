<x-shop-layout title="Keranjang">
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

        <a href="{{ route('catalog.index') }}"
           class="inline-flex items-center gap-1 text-sm font-medium text-brand-700 hover:underline">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M12.7 5.3a1 1 0 0 1 0 1.4L9.4 10l3.3 3.3a1 1 0 0 1-1.4 1.4l-4-4a1 1 0 0 1 0-1.4l4-4a1 1 0 0 1 1.4 0Z" clip-rule="evenodd" />
            </svg>
            Lanjut belanja
        </a>

        <h1 class="mt-3 text-xl font-bold tracking-tight sm:text-2xl">Keranjang</h1>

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

        @if ($items->isEmpty())
            <div class="mt-6 rounded-lg border border-neutral-200 bg-white px-6 py-16 text-center">
                <p class="text-base font-semibold">Keranjang masih kosong</p>
                <p class="mx-auto mt-1 max-w-sm text-sm text-neutral-500">
                    Pilih produk di katalog, lalu tambahkan ke keranjang.
                </p>
                <a href="{{ route('catalog.index') }}"
                   class="mt-5 inline-block rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700">
                    Mulai belanja
                </a>
            </div>
        @else
            <div class="mt-5 grid gap-6 lg:grid-cols-12">

                {{-- Daftar barang --}}
                <ul class="divide-y divide-neutral-200 overflow-hidden rounded-lg border border-neutral-200 bg-white lg:col-span-8">
                    @foreach ($items as $item)
                        @php
                            $product = $item->product;
                            $problem = null;
                            if (! $product->is_active) {
                                $problem = 'Produk ini tidak lagi dijual.';
                            } elseif ($item->quantity > $product->stock) {
                                $problem = 'Stok tersisa '.$product->stock.'. Kurangi jumlahnya.';
                            }
                        @endphp

                        <li class="flex gap-4 p-4 sm:p-5">
                            <a href="{{ route('catalog.show', $product) }}"
                               class="h-20 w-20 shrink-0 overflow-hidden rounded-lg border border-neutral-200 bg-neutral-100 sm:h-24 sm:w-24">
                                @if ($product->image)
                                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}"
                                         loading="lazy" class="h-full w-full object-cover">
                                @else
                                    <span class="flex h-full w-full items-center justify-center text-neutral-300">
                                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="3" y="4" width="18" height="16" rx="2" />
                                            <circle cx="9" cy="10" r="1.5" />
                                            <path d="m21 16-5-5-8 8" />
                                        </svg>
                                    </span>
                                @endif
                            </a>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-start justify-between gap-x-4 gap-y-1">
                                    <div class="min-w-0">
                                        <a href="{{ route('catalog.show', $product) }}"
                                           class="line-clamp-2 text-sm font-medium leading-snug hover:text-brand-700">
                                            {{ $product->name }}
                                        </a>
                                        <p class="mt-1 text-sm text-neutral-500">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <p class="whitespace-nowrap text-base font-bold">
                                        Rp {{ number_format($product->price * $item->quantity, 0, ',', '.') }}
                                    </p>
                                </div>

                                @if ($problem)
                                    <p class="mt-2 text-xs font-medium text-red-600">{{ $problem }}</p>
                                @endif

                                <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                                    <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <label for="qty-{{ $item->id }}" class="sr-only">Jumlah {{ $product->name }}</label>
                                        <input id="qty-{{ $item->id }}" type="number" name="quantity"
                                               value="{{ $item->quantity }}" min="1"
                                               class="h-9 w-20 rounded-lg border-neutral-300 text-sm shadow-sm focus:border-brand-600 focus:ring-1 focus:ring-brand-600">
                                        <button type="submit"
                                                class="h-9 rounded-lg border border-neutral-300 px-3 text-sm font-medium text-neutral-700 hover:bg-neutral-50">
                                            Simpan
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('cart.destroy', $item) }}"
                                          onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-medium text-red-600 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                {{-- Ringkasan belanja --}}
                <aside class="lg:col-span-4">
                    <div class="rounded-lg border border-neutral-200 bg-white p-5 lg:sticky lg:top-24">
                        <h2 class="text-base font-bold">Ringkasan belanja</h2>

                        <dl class="mt-4 space-y-2 text-sm">
                            <div class="flex justify-between gap-4">
                                <dt class="text-neutral-600">Total barang</dt>
                                <dd>{{ $items->sum('quantity') }}</dd>
                            </div>
                            <div class="flex justify-between gap-4 border-t border-neutral-200 pt-3 text-base font-bold">
                                <dt>Total harga</dt>
                                <dd>Rp {{ number_format($total, 0, ',', '.') }}</dd>
                            </div>
                        </dl>

                        @if ($hasProblem)
                            <p class="mt-3 text-xs text-red-600">Perbaiki barang bermasalah sebelum checkout.</p>
                            <button type="button" disabled
                                    class="mt-3 w-full cursor-not-allowed rounded-lg bg-neutral-200 px-5 py-2.5 text-sm font-semibold text-neutral-500">
                                Lanjut ke Checkout
                            </button>
                        @else
                            <a href="{{ route('checkout.create') }}"
                               class="mt-4 block w-full rounded-lg bg-brand-600 px-5 py-2.5 text-center text-sm font-semibold text-white hover:bg-brand-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600">
                                Lanjut ke Checkout
                            </a>
                        @endif
                    </div>
                </aside>
            </div>
        @endif
    </div>
</x-shop-layout>