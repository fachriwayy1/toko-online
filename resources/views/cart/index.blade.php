<x-shop-layout title="Keranjang Belanja">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('catalog.index') }}"
            class="mb-3 inline-flex items-center gap-1 text-sm font-medium text-brand-700 hover:underline">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M12.7 5.3a1 1 0 0 1 0 1.4L9.4 10l3.3 3.3a1 1 0 0 1-1.4 1.4l-4-4a1 1 0 0 1 0-1.4l4-4a1 1 0 0 1 1.4 0Z" clip-rule="evenodd" />
                </svg>
                Lanjut belanja
        </a>
        <h1 class="text-2xl font-bold mb-6">Keranjang Belanja</h1>

        @if (session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
        @endif

        @if ($items->isEmpty())
            <div class="bg-white rounded-lg shadow-sm p-8 text-center text-gray-500">
                Keranjang masih kosong.
                <a href="{{ route('catalog.index') }}" class="text-indigo-600 hover:underline">Lihat katalog</a>
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($items as $item)
                            @php
                                $product = $item->product;
                                $problem = null;
                                if (! $product->is_active) {
                                    $problem = 'Produk tidak lagi dijual.';
                                } elseif ($item->quantity > $product->stock) {
                                    $problem = 'Stok tersisa '.$product->stock.'.';
                                }
                            @endphp
                            <tr>
                                <td class="px-4 py-4">
                                    <a href="{{ route('catalog.show', $product) }}" class="font-medium hover:underline">
                                        {{ $product->name }}
                                    </a>
                                    @if ($problem)
                                        <p class="text-xs text-red-600 mt-1">{{ $problem }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4">
                                    <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="99"
                                               class="w-20 border-gray-300 rounded-md shadow-sm text-sm">
                                        <button type="submit" class="text-sm text-indigo-600 hover:underline">Ubah</button>
                                    </form>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    Rp {{ number_format($product->price * $item->quantity, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 text-right">
                                    <form method="POST" action="{{ route('cart.destroy', $item) }}"
                                          onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 bg-white rounded-lg shadow-sm p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-sm text-gray-500">Total belanja</p>
                    <p class="text-2xl font-bold text-indigo-700">Rp {{ number_format($total, 0, ',', '.') }}</p>
                    @if ($hasProblem)
                        <p class="text-xs text-red-600 mt-1">Perbaiki item bermasalah sebelum checkout.</p>
                    @endif
                </div>
                @if ($hasProblem)
                    <button type="button" disabled
                            class="px-5 py-2 rounded-md bg-gray-300 text-gray-500 cursor-not-allowed">
                        Checkout
                    </button>
                @else
                    <a href="{{ route('checkout.create') }}"
                        class="px-5 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-500">
                        Lanjut ke Checkout
                    </a>
                @endif
            </div>
        @endif
    </div>
</x-shop-layout>