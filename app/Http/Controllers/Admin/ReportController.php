<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /** Status yang dihitung sebagai penjualan (sudah dibayar) */
    private const SOLD_STATUSES = ['paid', 'processing', 'shipped', 'completed'];

    public function sales(Request $request)
    {
        return view('admin.reports.sales', $this->buildReport($request));
    }

    public function salesPdf(Request $request)
    {
        $data = $this->buildReport($request);

        $filename = 'laporan-penjualan-'.$data['from']->format('Ymd').'-'.$data['to']->format('Ymd').'.pdf';

        return Pdf::loadView('admin.reports.sales-pdf', $data)
            ->setPaper('a4', 'portrait')
            ->download($filename);
    }

    private function buildReport(Request $request): array
    {
        $request->mergeIfMissing([
            'from' => now()->startOfMonth()->toDateString(),
            'to'   => now()->toDateString(),
        ]);

        $request->validate([
            'from' => ['required', 'date_format:Y-m-d'],
            'to'   => ['required', 'date_format:Y-m-d', 'after_or_equal:from'],
        ]);

        $from = Carbon::createFromFormat('Y-m-d', $request->input('from'))->startOfDay();
        $to   = Carbon::createFromFormat('Y-m-d', $request->input('to'))->endOfDay();
        $range = [$from, $to];

        $orders = Order::with('user')
            ->whereIn('status', self::SOLD_STATUSES)
            ->whereBetween('created_at', $range)
            ->orderBy('created_at')
            ->get();

        $daily = $orders
            ->groupBy(fn ($order) => $order->created_at->format('Y-m-d'))
            ->map(fn ($group, $date) => [
                'date'    => Carbon::createFromFormat('Y-m-d', $date),
                'count'   => $group->count(),
                'revenue' => $group->sum('total'),
            ])
            ->values();

        $items = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereIn('orders.status', self::SOLD_STATUSES)
            ->whereBetween('orders.created_at', $range);

        $itemsSold = (clone $items)->sum('order_items.quantity');

        $topProducts = (clone $items)
            ->select(
                'order_items.product_name',
                DB::raw('SUM(order_items.quantity) as qty'),
                DB::raw('SUM(order_items.subtotal) as revenue')
            )
            ->groupBy('order_items.product_name')
            ->orderByDesc('qty')
            ->limit(10)
            ->get();

        return [
            'from'         => $from,
            'to'           => $to,
            'orders'       => $orders,
            'ordersCount'  => $orders->count(),
            'totalRevenue' => $orders->sum('total'),
            'itemsSold'    => (int) $itemsSold,
            'daily'        => $daily,
            'topProducts'  => $topProducts,
        ];
    }
}