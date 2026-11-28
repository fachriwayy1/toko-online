<?php

namespace App\Http\Controllers;

use App\Exceptions\CheckoutException;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function create(Request $request)
    {
        $cart = $request->user()->cart()->firstOrCreate();
        $items = $cart->items()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $hasProblem = $items->contains(
            fn ($item) => ! $item->product->is_active || $item->quantity > $item->product->stock
        );

        if ($hasProblem) {
            return redirect()->route('cart.index')
                ->with('error', 'Perbaiki item bermasalah di keranjang sebelum checkout.');
        }

        $total = $items->sum(fn ($item) => $item->product->price * $item->quantity);

        return view('checkout.create', compact('items', 'total'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'shipping_address' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        $user = $request->user();
        $cart = $user->cart()->firstOrCreate();

        try {
            $order = DB::transaction(function () use ($cart, $user, $data) {
                $items = $cart->items()->get();

                if ($items->isEmpty()) {
                    throw new CheckoutException('Keranjang masih kosong.');
                }

                // Kunci baris produk supaya stok tidak terjual ganda
                $products = Product::whereIn('id', $items->pluck('product_id'))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $total = 0;
                $rows = [];

                foreach ($items as $item) {
                    $product = $products->get($item->product_id);

                    if (! $product || ! $product->is_active) {
                        throw new CheckoutException('Ada produk di keranjang yang tidak lagi dijual.');
                    }

                    if ($item->quantity > $product->stock) {
                        throw new CheckoutException(
                            'Stok "'.$product->name.'" tidak mencukupi. Stok tersedia: '.$product->stock.'.'
                        );
                    }

                    $subtotal = $product->price * $item->quantity;
                    $total += $subtotal;

                    // Nama dan harga disalin agar riwayat pesanan tidak berubah
                    $rows[] = [
                        'product_id'   => $product->id,
                        'product_name' => $product->name,
                        'price'        => $product->price,
                        'quantity'     => $item->quantity,
                        'subtotal'     => $subtotal,
                    ];

                    $product->decrement('stock', $item->quantity);
                }

                $order = Order::create([
                    'order_code'       => 'ORD-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                    'user_id'          => $user->id,
                    'total'            => $total,
                    'shipping_address' => $data['shipping_address'],
                    'status'           => 'pending',
                ]);

                $order->items()->createMany($rows);
                $cart->items()->delete();

                return $order;
            });
        } catch (CheckoutException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan ke pembayaran.');
    }
}