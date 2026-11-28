<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /** Status saat ini => status berikutnya yang boleh dipilih admin */
    private const NEXT_STATUS = [
        'paid'       => 'processing',
        'processing' => 'shipped',
        'shipped'    => 'completed',
    ];

    public function index(Request $request)
    {
        $request->validate([
            'status' => ['nullable', Rule::in(array_keys(Order::STATUS_LABELS))],
            'q'      => ['nullable', 'string', 'max:100'],
        ]);

        $orders = Order::with('user')
            ->withCount('items')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('q'), fn ($query) => $query->where('order_code', 'like', '%'.$request->q.'%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items', 'payments']);

        return view('admin.orders.show', [
            'order'      => $order,
            'nextStatus' => self::NEXT_STATUS[$order->status] ?? null,
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_values(self::NEXT_STATUS))],
        ]);

        // Status yang harus dimiliki pesanan agar boleh pindah ke status tujuan
        $required = array_search($data['status'], self::NEXT_STATUS, true);

        $updated = Order::whereKey($order->id)
            ->where('status', $required)
            ->update(['status' => $data['status']]);

        if (! $updated) {
            return back()->with('error', 'Status pesanan tidak dapat diubah ke "'.Order::STATUS_LABELS[$data['status']].'".');
        }

        return back()->with('success', 'Status pesanan diperbarui menjadi "'.Order::STATUS_LABELS[$data['status']].'".');
    }
}