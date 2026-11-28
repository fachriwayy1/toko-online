<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransNotificationController extends Controller
{
    public function __invoke(Request $request, MidtransService $midtrans): JsonResponse
    {
        $payload = $request->all();

        foreach (['order_id', 'status_code', 'gross_amount', 'signature_key'] as $field) {
            if (! isset($payload[$field]) || ! is_scalar($payload[$field])) {
                return response()->json(['message' => 'Payload tidak valid.'], 400);
            }
        }

        // 1. Pastikan notifikasi benar-benar dari Midtrans
        if (! $this->signatureIsValid($payload)) {
            Log::warning('Midtrans notification: signature tidak valid', [
                'order_id' => $payload['order_id'],
            ]);

            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        // 2. Pastikan pesanannya ada
        $order = Order::where('order_code', $payload['order_id'])->first();

        if (! $order) {
            return response()->json(['message' => 'Pesanan tidak ditemukan.'], 404);
        }

        // 3. Pastikan nominalnya sama dengan total pesanan
        if ((int) round((float) $payload['gross_amount']) !== (int) round((float) $order->total)) {
            Log::warning('Midtrans notification: nominal tidak sesuai', [
                'order_id' => $order->order_code,
                'received' => $payload['gross_amount'],
                'expected' => $order->total,
            ]);

            return response()->json(['message' => 'Nominal tidak sesuai.'], 400);
        }

        // 4. Abaikan notifikasi "pending" yang terlambat datang
        if ($order->status !== 'pending' && ($payload['transaction_status'] ?? null) === 'pending') {
            return response()->json(['message' => 'Diabaikan.']);
        }

        $midtrans->syncOrder($order, $payload);

        return response()->json(['message' => 'OK']);
    }

    private function signatureIsValid(array $payload): bool
    {
        $input = $payload['order_id'].$payload['status_code'].$payload['gross_amount'];
        $received = strtolower((string) $payload['signature_key']);

        $secrets = array_filter([
            config('midtrans.signature_key'),
            config('midtrans.server_key'),
        ]);

        foreach ($secrets as $secret) {
            if (hash_equals(hash('sha512', $input.$secret), $received)) {
                return true;
            }
        }

        return false;
    }
}