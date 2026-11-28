<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Penjualan</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Filter --}}
            <form method="GET" action="{{ route('admin.reports.sales') }}"
                  class="bg-white shadow-sm sm:rounded-lg p-4 flex flex-col sm:flex-row sm:items-end gap-3">
                <div>
                    <label for="from" class="block text-sm text-gray-600">Dari tanggal</label>
                    <input type="date" id="from" name="from" value="{{ $from->toDateString() }}"
                           class="mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <x-input-error :messages="$errors->get('from')" class="mt-1" />
                </div>
                <div>
                    <label for="to" class="block text-sm text-gray-600">Sampai tanggal</label>
                    <input type="date" id="to" name="to" value="{{ $to->toDateString() }}"
                           class="mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <x-input-error :messages="$errors->get('to')" class="mt-1" />
                </div>
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">Terapkan</button>
                <a href="{{ route('admin.reports.sales.pdf', ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}"
                   class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-500 text-center">Cetak PDF</a>
            </form>

            <p class="text-sm text-gray-500">
                Periode {{ $from->format('d M Y') }} sampai {{ $to->format('d M Y') }}. Hanya pesanan yang sudah dibayar yang dihitung.
            </p>

            {{-- Ringkasan --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <p class="text-sm text-gray-500">Jumlah pesanan</p>
                    <p class="text-2xl font-bold">{{ $ordersCount }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <p class="text-sm text-gray-500">Total pendapatan</p>
                    <p class="text-2xl font-bold text-indigo-700">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <p class="text-sm text-gray-500">Barang terjual</p>
                    <p class="text-2xl font-bold">{{ $itemsSold }}</p>
                </div>
            </div>

            {{-- Per hari --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <h3 class="font-semibold mb-3">Penjualan per hari</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="py-2 text-left text-xs font-medium text-gray-500 uppercase">Jumlah pesanan</th>
                            <th class="py-2 text-right text-xs font-medium text-gray-500 uppercase">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($daily as $row)
                            <tr>
                                <td class="py-3">{{ $row['date']->format('d M Y') }}</td>
                                <td class="py-3">{{ $row['count'] }}</td>
                                <td class="py-3 text-right whitespace-nowrap">Rp {{ number_format($row['revenue'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-4 text-center text-gray-500">Tidak ada penjualan pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Produk terlaris --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <h3 class="font-semibold mb-3">Produk terlaris</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="py-2 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                            <th class="py-2 text-left text-xs font-medium text-gray-500 uppercase">Terjual</th>
                            <th class="py-2 text-right text-xs font-medium text-gray-500 uppercase">Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($topProducts as $product)
                            <tr>
                                <td class="py-3">{{ $product->product_name }}</td>
                                <td class="py-3">{{ $product->qty }}</td>
                                <td class="py-3 text-right whitespace-nowrap">Rp {{ number_format($product->revenue, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-4 text-center text-gray-500">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Daftar pesanan --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <h3 class="font-semibold mb-3">Daftar pesanan</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="py-2 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                            <th class="py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="py-2 text-left text-xs font-medium text-gray-500 uppercase">Pelanggan</th>
                            <th class="py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="py-2 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($orders as $order)
                            <tr>
                                <td class="py-3 whitespace-nowrap">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-600 hover:underline">{{ $order->order_code }}</a>
                                </td>
                                <td class="py-3 whitespace-nowrap">{{ $order->created_at->format('d M Y H:i') }}</td>
                                <td class="py-3">{{ $order->user->name }}</td>
                                <td class="py-3"><x-order-status :order="$order" /></td>
                                <td class="py-3 text-right whitespace-nowrap">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-4 text-center text-gray-500">Tidak ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>