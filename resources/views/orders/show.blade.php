<x-shop-layout :title="'Pesanan '.$order->order_code">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <a href="{{ route('orders.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Semua pesanan</a>

        @if (session('success'))
            <div class="mt-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="mt-4 p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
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
            <div class="mt-6 p-4 rounded bg-yellow-50 text-yellow-800">
                <p class="text-sm mb-3">Pesanan menunggu pembayaran. Setelah membayar, klik "Cek status pembayaran".</p>
                <div class="flex flex-wrap items-center gap-4">
                    <button type="button" id="pay-button"
                        class="px-5 py-2 rounded-md bg-indigo-600 text-white hover:bg-indigo-500 disabled:opacity-60">
                    Bayar Sekarang
                    </button>
                    <form method="POST" action="{{ route('orders.check', $order) }}">
                        @csrf
                        <button type="submit" class="text-sm underline">Cek status pembayaran</button>
                    </form>
                </div>
                <p id="pay-error" class="hidden mt-3 text-sm text-red-700"></p>
            </div>
            @endif
        </div>
    </div>
    @if ($order->status === 'pending')
        @push('scripts')
            <script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
                data-client-key="{{ config('midtrans.client_key') }}"></script>
            <script>
                const payButton = document.getElementById('pay-button');
                const payError = document.getElementById('pay-error');

                function showPayError(message) {
                    payError.textContent = message;
                    payError.classList.remove('hidden');
                }

                payButton.addEventListener('click', async () => {
                    payError.classList.add('hidden');
                    payButton.disabled = true;

                try {
                    const response = await fetch(@json(route('orders.pay', $order)), {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                    });
                    const data = await response.json();

                    if (! response.ok) {
                        throw new Error(data.message || 'Gagal memulai pembayaran.');
                    }

                    window.snap.pay(data.snap_token, {
                        onSuccess: () => window.location.reload(),
                        onPending: () => window.location.reload(),
                        onError: () => showPayError('Pembayaran gagal. Silakan coba lagi.'),
                        onClose: () => {},
                    });
                } catch (e) {
                    showPayError(e.message);
                } finally {
                    payButton.disabled = false;
                }
            });
            </script>
        @endpush
    @endif
</x-shop-layout>