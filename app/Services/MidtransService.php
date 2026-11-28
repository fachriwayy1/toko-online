<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    public function getSnapToken(Order $order): string
    {
        if ($order->snap_token) {
            return $order->snap_token;
        }

        $order->loadMissing(['items', 'user']);

        $params = [
            'transaction_details' => [
                'order_id'     => $order->order_code,
                'gross_amount' => (int) round($order->total),
            ],
            'item_details' => $order->items->map(fn ($item) => [
                'id'       => (string) ($item->product_id ?? 'item-'.$item->id),
                'price'    => (int) round($item->price),
                'quantity' => (int) $item->quantity,
                'name'     => Str::limit($item->product_name, 50, ''),
            ])->all(),
            'customer_details' => array_filter([
                'first_name' => $order->user->name,
                'email'      => $order->user->email,
                'phone'      => $order->user->phone,
            ]),
        ];

        $token = Snap::getSnapToken($params);

        $order->update(['snap_token' => $token]);

        return $token;
    }

    public function fetchStatus(Order $order): array
    {
        return json_decode(json_encode(Transaction::status($order->order_code)), true);
    }

    /**
     * Terapkan status dari Midtrans ke pesanan. Aman dipanggil berulang.
     */
    public function syncOrder(Order $order, array $status): string
    {
        $transactionStatus = $status['transaction_status'] ?? null;
        $fraudStatus = $status['fraud_status'] ?? null;

        $newStatus = match (true) {
            $transactionStatus === 'settlement' => 'paid',
            $transactionStatus === 'capture' && $fraudStatus !== 'challenge' => 'paid',
            $transactionStatus === 'cancel' => 'cancelled',
            $transactionStatus === 'expire' => 'expired',
            default => null,
        };

        return DB::transaction(function () use ($order, $status, $transactionStatus, $newStatus) {
            $locked = Order::with('items')->whereKey($order->id)->lockForUpdate()->firstOrFail();

            $payment = Payment::updateOrCreate(
                ['order_id' => $locked->id, 'transaction_id' => $status['transaction_id'] ?? null],
                [
                    'payment_type'       => $status['payment_type'] ?? null,
                    'transaction_status' => $transactionStatus,
                    'gross_amount'       => $status['gross_amount'] ?? null,
                    'raw_response'       => $status,
                ]
            );

            // Hanya pesanan yang masih pending yang boleh berubah
            if ($newStatus === null || $locked->status !== 'pending') {
                return $locked->status;
            }

            $locked->update(['status' => $newStatus]);

            if ($newStatus === 'paid') {
                $payment->update(['paid_at' => now()]);
            } else {
                // cancelled atau expired: kembalikan stok
                foreach ($locked->items as $item) {
                    if ($item->product_id) {
                        Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                    }
                }
            }

            return $newStatus;
        });
    }
}