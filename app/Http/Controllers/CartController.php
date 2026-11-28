<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->user()->cart()->firstOrCreate();
        $items = $cart->items()->with('product')->get();

        $total = $items->sum(fn ($item) => $item->product->price * $item->quantity);

        $hasProblem = $items->contains(
            fn ($item) => ! $item->product->is_active || $item->quantity > $item->product->stock
        );

        return view('cart.index', compact('items', 'total', 'hasProblem'));
    }

    public function store(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $cart = $request->user()->cart()->firstOrCreate();
        $item = $cart->items()->firstOrNew(['product_id' => $product->id]);

        $newQuantity = ($item->exists ? $item->quantity : 0) + $data['quantity'];

        if ($newQuantity > $product->stock) {
            return back()->with('error', 'Stok tidak mencukupi. Stok tersedia: '.$product->stock.'.');
        }

        $item->quantity = $newQuantity;
        $item->save();

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $item)
    {
        $this->authorizeItem($request, $item);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        if ($data['quantity'] > $item->product->stock) {
            return back()->with('error', 'Stok tidak mencukupi. Stok tersedia: '.$item->product->stock.'.');
        }

        $item->update(['quantity' => $data['quantity']]);

        return back()->with('success', 'Jumlah diperbarui.');
    }

    public function destroy(Request $request, CartItem $item)
    {
        $this->authorizeItem($request, $item);

        $item->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    private function authorizeItem(Request $request, CartItem $item): void
    {
        abort_unless((int) $item->cart->user_id === (int) $request->user()->id, 403);
    }
}