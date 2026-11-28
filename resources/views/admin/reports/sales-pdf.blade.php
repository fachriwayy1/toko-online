<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h1 { font-size: 16px; margin: 0 0 4px; }
        h2 { font-size: 13px; margin: 18px 0 6px; }
        p { margin: 0 0 4px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 5px 6px; }
        th { background: #eee; text-align: left; }
        .right { text-align: right; }
        .muted { color: #555; }
    </style>
</head>
<body>
    <h1>Laporan Penjualan</h1>
    <p class="muted">{{ config('app.name') }}</p>
    <p>Periode: {{ $from->format('d M Y') }} sampai {{ $to->format('d M Y') }}</p>
    <p class="muted">Hanya pesanan yang sudah dibayar yang dihitung. Dicetak: {{ now()->format('d M Y H:i') }}</p>

    <h2>Ringkasan</h2>
    <table>
        <tr><th>Jumlah pesanan</th><td class="right">{{ $ordersCount }}</td></tr>
        <tr><th>Total pendapatan</th><td class="right">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td></tr>
        <tr><th>Barang terjual</th><td class="right">{{ $itemsSold }}</td></tr>
    </table>

    <h2>Penjualan per hari</h2>
    <table>
        <thead>
            <tr><th>Tanggal</th><th>Jumlah pesanan</th><th class="right">Pendapatan</th></tr>
        </thead>
        <tbody>
            @forelse ($daily as $row)
                <tr>
                    <td>{{ $row['date']->format('d M Y') }}</td>
                    <td>{{ $row['count'] }}</td>
                    <td class="right">Rp {{ number_format($row['revenue'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3">Tidak ada penjualan pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Produk terlaris</h2>
    <table>
        <thead>
            <tr><th>Produk</th><th>Terjual</th><th class="right">Pendapatan</th></tr>
        </thead>
        <tbody>
            @forelse ($topProducts as $product)
                <tr>
                    <td>{{ $product->product_name }}</td>
                    <td>{{ $product->qty }}</td>
                    <td class="right">Rp {{ number_format($product->revenue, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Daftar pesanan</h2>
    <table>
        <thead>
            <tr><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Status</th><th class="right">Total</th></tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $order->order_code }}</td>
                    <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->statusLabel() }}</td>
                    <td class="right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Tidak ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>