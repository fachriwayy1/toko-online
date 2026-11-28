<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Pesanan</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Semua pesanan</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                    <div>
                        <p class="text-sm text-gray-500">Kode pesanan</p>
                        <p class="text-xl font-bold">{{ $order->order_code }}</p>
                        <p class="text-sm text-gray-500 mt-1">{{ $order->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <x-order-status :order="$order" />
                </div>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-500">Pelanggan</p>
                        <p class="mt-1">{{ $order->user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $order->user->email }}</p>
                        @if ($order->user->phone)
                            <p class="text-sm text-gray-500">{{ $order->user->phone }}</p>
                        @endif
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Alamat pengiriman</p>
                        <p class="mt-1">{!! nl2br(e($order->shipping_address)) !!}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <h3 class="font-semibold mb-3">Rincian barang</h3>
                <table class="min-w-full divide-y divide-gray-200">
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
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <h3 class="font-semibold mb-3">Riwayat pembayaran (Midtrans)</h3>
                @if ($order->payments->isEmpty())
                    <p class="text-sm text-gray-500">Belum ada catatan pembayaran.</p>
                @else
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="py-2 text-left text-xs font-medium text-gray-500 uppercase">Metode</th>
                                <th class="py-2 text-left text-xs font-medium text-gray-500 uppercase">Status transaksi</th>
                                <th class="py-2 text-left text-xs font-medium text-gray-500 uppercase">Waktu bayar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($order->payments as $payment)
                                <tr>
                                    <td class="py-3">{{ $payment->payment_type ?? '-' }}</td>
                                    <td class="py-3">{{ $payment->transaction_status ?? '-' }}</td>
                                    <td class="py-3">{{ $payment->paid_at ? $payment->paid_at->format('d M Y H:i') : '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">Proses pesanan</h3>
                @if ($nextStatus)
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}"
                          onsubmit="return confirm('Ubah status pesanan?')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $nextStatus }}">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-500">
                            Ubah status ke: {{ \App\Models\Order::STATUS_LABELS[$nextStatus] }}
                        </button>
                    </form>
                @elseif ($order->status === 'pending')
                    <p class="text-sm text-gray-500">Menunggu pembayaran dari pelanggan. Status berubah otomatis setelah Midtrans mengonfirmasi.</p>
                @else
                    <p class="text-sm text-gray-500">Tidak ada tindakan lanjutan untuk status ini.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>