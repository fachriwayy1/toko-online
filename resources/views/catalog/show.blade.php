<x-shop-layout :title="$product->name">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('catalog.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Kembali ke katalog</a>

        @if (session('success'))
            <div class="mt-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mt-4 p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
        @endif

        <div class="mt-4 bg-white rounded-lg shadow-sm p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                @if ($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}"
                         class="w-full rounded-lg object-cover">
                @else
                    <div class="h-64 w-full bg-gray-200 rounded-lg flex items-center justify-center text-gray-400">
                        Tanpa foto
                    </div>
                @endif
            </div>

            <div>
                <p class="text-sm text-gray-500">{{ $product->category->name }}</p>
                <h1 class="text-2xl font-bold mt-1">{{ $product->name }}</h1>
                <p class="mt-3 text-2xl font-bold text-indigo-700">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>

                <p class="mt-2 text-sm {{ $product->stock > 0 ? 'text-green-700' : 'text-red-700' }}">
                    {{ $product->stock > 0 ? 'Stok tersedia: '.$product->stock : 'Stok habis' }}
                </p>

                @if ($product->description)
                    <div class="mt-4 text-gray-700">{!! nl2br(e($product->description)) !!}</div>
                @endif

                <div class="mt-6">
                    @guest
                        <a href="{{ route('login') }}"
                           class="inline-block px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">
                            Masuk untuk membeli
                        </a>
                    @endguest

                    @auth
                        @if (auth()->user()->isAdmin())
                            <p class="text-sm text-gray-500">Akun admin tidak dapat berbelanja.</p>
                        @elseif ($product->stock > 0)
                            <form method="POST" action="{{ route('cart.store', $product) }}" class="flex flex-wrap items-center gap-3">
                                @csrf
                                <input type="number" name="quantity" value="1" min="1"
                                        class="w-24 rounded-lg border-neutral-300 shadow-sm focus:border-brand-600 focus:ring-1 focus:ring-brand-600">
                                <button type="submit" formaction="{{ route('checkout.buy-now', $product) }}"
                                        class="rounded-lg bg-brand-600 px-5 py-2 text-sm font-semibold text-white hover:bg-brand-700">
                                    Beli Sekarang
                                </button>
                                <button type="submit"
                                        class="rounded-lg border border-brand-600 px-5 py-2 text-sm font-semibold text-brand-700 hover:bg-brand-50">
                                    Tambah ke Keranjang
                                </button>
                            </form>
                            <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                        @endif
                    @endauth
                </div>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <h2 class="text-lg font-semibold mt-10 mb-4">Produk lain di kategori ini</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ($related as $item)
                    <a href="{{ route('catalog.show', $item) }}"
                       class="bg-white rounded-lg shadow-sm p-3 hover:shadow-md transition block">
                        <h3 class="font-semibold leading-snug">{{ $item->name }}</h3>
                        <p class="text-indigo-700 font-bold">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-shop-layout>    