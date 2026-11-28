<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private MidtransService $midtrans)
    {
    }

    public function token(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);

        if ($order->status !== 'pending') {
            return response()->json(['message' => 'Pesanan ini tidak bisa dibayar.'], 422);
        }

        try {
            $token = $this->midtrans->getSnapToken($order);
        } catch (\Throwable $e) {
            report($e);

            return response()->json(['message' => 'Gagal menghubungi layanan pembayaran. Coba lagi.'], 502);
        }

        return response()->json(['snap_token' => $token]);
    }

    public function check(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);

        try {
            $status = $this->midtrans->fetchStatus($order);
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Status pembayaran belum bisa diambil. Jika Anda belum membayar, ini normal.');
        }

        $this->midtrans->syncOrder($order, $status);

        return back()->with('success', 'Status pembayaran diperbarui.');
    }

    private function authorizeOrder(Request $request, Order $order): void
    {
        abort_unless((int) $order->user_id === (int) $request->user()->id, 403);
    }
}