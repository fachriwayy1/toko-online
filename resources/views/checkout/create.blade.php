<x-shop-layout title="Checkout">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-2xl font-bold mb-6">Checkout</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-lg shadow-sm p-6">
                <h2 class="font-semibold mb-4">Alamat pengiriman</h2>
                <form method="POST" action="{{ route('checkout.store') }}">
                    @csrf
                        @if ($direct)
                        <input type="hidden" name="langsung" value="1">
                        @endif
                    <textarea name="shipping_address" rows="4"
                              placeholder="Nama penerima, alamat lengkap, kota, kode pos, nomor telepon"
                              class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('shipping_address') }}</textarea>
                    <x-input-error :messages="$errors->get('shipping_address')" class="mt-2" />

                    <div class="mt-6 flex items-center gap-3">
                        <x-primary-button>Buat Pesanan</x-primary-button>
                        <a href="{{ $direct ? route('catalog.show', $items->first()->product) : route('cart.index') }}"
                            class="text-sm text-gray-600 underline">
                            {{ $direct ? 'Kembali ke produk' : 'Kembali ke keranjang' }}
                        </a>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="font-semibold mb-4">Ringkasan pesanan</h2>
                <ul class="divide-y divide-gray-200">
                    @foreach ($items as $item)
                        <li class="py-2 flex justify-between gap-3 text-sm">
                            <span>{{ $item->product->name }} &times; {{ $item->quantity }}</span>
                            <span class="whitespace-nowrap">
                                Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                            </span>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4 pt-4 border-t border-gray-200 flex justify-between font-bold">
                    <span>Total</span>
                    <span class="text-indigo-700">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</x-shop-layout>