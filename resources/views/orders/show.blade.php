<x-shop-layout :title="'Pesanan '.$order->order_code">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('orders.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Semua pesanan</a>

        @if (session('success'))
            <div class="mt-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif

        <div class="mt-4 bg-white rounded-lg shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                <div>
                    <p class="text-sm text-gray-500">Kode pesanan</p>
                    <h1 class="text-xl font-bold">{{ $order->order_code }}</h1>
                    <p class="text-sm text-gray-500 mt-1">{{ $order->created_at->format('d M Y H:i') }}</p>
                </div>
                <x-order-status :order="$order" />
            </div>

            <div class="mt-6">
                <p class="text-sm text-gray-500">Alamat pengiriman</p>
                <p class="mt-1">{!! nl2br(e($order->shipping_address)) !!}</p>
            </div>

            <table class="mt-6 min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="py-2 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                        <th class="py-2 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                        <th class="py-2 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                        <th class="py-2 text-right text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($order->items as $item)
                        <tr>
                            <td class="py-3">{{ $item->product_name }}</td>
                            <td class="py-3 whitespace-nowrap">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="py-3">{{ $item->quantity }}</td>
                            <td class="py-3 text-right whitespace-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4 pt-4 border-t border-gray-200 flex justify-between text-lg font-bold">
                <span>Total</span>
                <span class="text-indigo-700">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>

            @if ($order->status === 'pending')
                <div class="mt-6 p-4 rounded bg-yellow-50 text-yellow-800 text-sm">
                    Pesanan menunggu pembayaran. Tombol bayar dengan Midtrans akan ditambahkan pada tahap berikutnya.
                </div>
            @endif
        </div>
    </div>
</x-shop-layout>