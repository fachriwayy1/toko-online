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
    /**
     * Beli langsung: simpan pilihan di sesi, lalu buka halaman checkout
     * tanpa menyentuh isi keranjang.
     */
    public function buyNow(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        if ($data['quantity'] > $product->stock) {
            return back()->with('error', 'Stok tidak mencukupi. Stok tersedia: '.$product->stock.'.');
        }

        $request->session()->put('buy_now', [
            'product_id' => $product->id,
            'quantity'   => (int) $data['quantity'],
        ]);

        return redirect()->route('checkout.create', ['langsung' => 1]);
    }

    public function create(Request $request)
    {
        $direct = $request->boolean('langsung');

        if ($direct) {
            $buyNow = $request->session()->get('buy_now');
            $product = $buyNow ? Product::find($buyNow['product_id']) : null;

            if (! $product || ! $product->is_active) {
                $request->session()->forget('buy_now');

                return redirect()->route('catalog.index');
            }

            if ($buyNow['quantity'] > $product->stock) {
                return redirect()->route('catalog.show', $product)
                    ->with('error', 'Stok tidak mencukupi. Stok tersedia: '.$product->stock.'.');
            }

            $items = collect([(object) ['product' => $product, 'quantity' => $buyNow['quantity']]]);
        } else {
            // Checkout dari keranjang: buang sisa pilihan beli langsung yang lama
            $request->session()->forget('buy_now');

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
        }

        $total = $items->sum(fn ($item) => $item->product->price * $item->quantity);

        return view('checkout.create', compact('items', 'total', 'direct'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'shipping_address' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        $user = $request->user();
        $direct = $request->boolean('langsung');
        $buyNow = $direct ? $request->session()->get('buy_now') : null;

        if ($direct && ! $buyNow) {
            return redirect()->route('catalog.index');
        }

        $cart = $user->cart()->firstOrCreate();

        try {
            $order = DB::transaction(function () use ($cart, $user, $data, $direct, $buyNow) {
                // Sumber barang: satu produk (beli langsung) atau isi keranjang
                $lines = $direct
                    ? collect([$buyNow])
                    : $cart->items()->get()->map(fn ($item) => [
                        'product_id' => $item->product_id,
                        'quantity'   => $item->quantity,
                    ]);

                if ($lines->isEmpty()) {
                    throw new CheckoutException('Keranjang masih kosong.');
                }

                // Kunci baris produk supaya stok tidak terjual ganda
                $products = Product::whereIn('id', $lines->pluck('product_id'))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $total = 0;
                $rows = [];

                foreach ($lines as $line) {
                    $product = $products->get($line['product_id']);

                    if (! $product || ! $product->is_active) {
                        throw new CheckoutException('Ada produk yang tidak lagi dijual.');
                    }

                    if ($line['quantity'] > $product->stock) {
                        throw new CheckoutException(
                            'Stok "'.$product->name.'" tidak mencukupi. Stok tersedia: '.$product->stock.'.'
                        );
                    }

                    $subtotal = $product->price * $line['quantity'];
                    $total += $subtotal;

                    // Nama dan harga disalin agar riwayat pesanan tidak berubah
                    $rows[] = [
                        'product_id'   => $product->id,
                        'product_name' => $product->name,
                        'price'        => $product->price,
                        'quantity'     => $line['quantity'],
                        'subtotal'     => $subtotal,
                    ];

                    $product->decrement('stock', $line['quantity']);
                }

                $order = Order::create([
                    'order_code'       => 'ORD-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                    'user_id'          => $user->id,
                    'total'            => $total,
                    'shipping_address' => $data['shipping_address'],
                    'status'           => 'pending',
                ]);

                $order->items()->createMany($rows);

                // Keranjang hanya dikosongkan kalau checkout berasal dari keranjang
                if (! $direct) {
                    $cart->items()->delete();
                }

                return $order;
            });
        } catch (CheckoutException $e) {
            $back = $direct
                ? route('catalog.show', $buyNow['product_id'])
                : route('cart.index');

            return redirect($back)->with('error', $e->getMessage());
        }

        if ($direct) {
            $request->session()->forget('buy_now');
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan ke pembayaran.');
    }
}