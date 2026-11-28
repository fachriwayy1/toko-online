<x-shop-layout title="Pesanan Saya">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-2xl font-bold mb-6">Pesanan Saya</h1>

        <div class="bg-white rounded-lg shadow-sm overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Item</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="px-4 py-4 font-medium whitespace-nowrap">{{ $order->order_code }}</td>
                            <td class="px-4 py-4 text-gray-500 whitespace-nowrap">{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-4">{{ $order->items_count }}</td>
                            <td class="px-4 py-4 whitespace-nowrap">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td class="px-4 py-4"><x-order-status :order="$order" /></td>
                            <td class="px-4 py-4 text-right">
                                <a href="{{ route('orders.show', $order) }}" class="text-indigo-600 hover:underline">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                Belum ada pesanan.
                                <a href="{{ route('catalog.index') }}" class="text-indigo-600 hover:underline">Lihat katalog</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $orders->links() }}</div>
    </div>
</x-shop-layout>