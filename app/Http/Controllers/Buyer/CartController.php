<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $cart = Cart::with(['umkm', 'items.product'])->where('buyer_id', $user->id)->first();

        return view('buyer.cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
            'force_replace' => 'nullable|boolean',
        ], [
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists' => 'Produk tidak ditemukan.',
            'quantity.integer' => 'Jumlah produk harus berupa angka.',
            'quantity.min' => 'Jumlah produk minimal 1.',
        ]);

        $user = Auth::user();
        $product = Product::with('umkm')->findOrFail($request->product_id);
        $quantity = (int) $request->input('quantity', 1);

        // Check product availability and stock (max quantity follows product stock)
        if ($product->availability_status !== 'available') {
            return back()->with('error', "Maaf, produk {$product->product_name} sedang tidak tersedia.");
        }

        if ($product->stock <= 0 || $product->stock < $quantity) {
            return back()->with('error', "Maaf, stok produk {$product->product_name} tidak mencukupi (tersedia: {$product->stock}).");
        }

        $cart = Cart::where('buyer_id', $user->id)->first();

        // Single-UMKM Rule (BR-004 & FR-023)
        if ($cart && $cart->items()->count() > 0 && $cart->umkm_id != $product->umkm_id) {
            if ($request->boolean('force_replace')) {
                // User agreed to replace cart with new UMKM
                $cart->items()->delete();
                $cart->umkm_id = $product->umkm_id;
                $cart->save();
            } else {
                $existingUmkm = $cart->umkm ? $cart->umkm->business_name : 'UMKM lain';
                return back()->with('conflict_modal', [
                    'message' => "Keranjang Anda saat ini berisi produk dari {$existingUmkm}. Sesuai ketentuan, satu pesanan hanya dapat memproses produk dari satu UMKM.",
                    'new_product_id' => $product->id,
                    'new_quantity' => $quantity,
                    'new_umkm_name' => $product->umkm ? $product->umkm->business_name : 'UMKM lain',
                ]);
            }
        }

        if (!$cart) {
            $cart = Cart::create([
                'buyer_id' => $user->id,
                'umkm_id' => $product->umkm_id,
            ]);
        } elseif ($cart->items()->count() === 0) {
            $cart->umkm_id = $product->umkm_id;
            $cart->save();
        }

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $quantity;
            if ($product->stock < $newQuantity) {
                return back()->with('error', "Stok {$product->product_name} tidak mencukupi (tersedia: {$product->stock}, di keranjang: {$cartItem->quantity}).");
            }
            $cartItem->quantity = $newQuantity;
            $cartItem->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        return redirect()->route('buyer.cart')->with('success', "{$product->product_name} berhasil ditambahkan ke keranjang!");
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ], [
            'quantity.required' => 'Jumlah produk wajib diisi.',
            'quantity.integer' => 'Jumlah produk harus berupa angka.',
            'quantity.min' => 'Jumlah produk minimal 1.',
        ]);

        $user = Auth::user();
        $cart = Cart::where('buyer_id', $user->id)->firstOrFail();
        $item = CartItem::with('product')->where('cart_id', $cart->id)->findOrFail($id);
        $quantity = (int) $request->input('quantity');

        if ($item->product->availability_status !== 'available') {
            return back()->with('error', "Maaf, produk {$item->product->product_name} sedang tidak tersedia.");
        }

        if ($item->product->stock <= 0 || $item->product->stock < $quantity) {
            return back()->with('error', "Stok {$item->product->product_name} hanya tersisa {$item->product->stock}.");
        }

        $item->quantity = $quantity;
        $item->save();

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function remove($id)
    {
        $user = Auth::user();
        $cart = Cart::where('buyer_id', $user->id)->firstOrFail();
        $item = CartItem::where('cart_id', $cart->id)->findOrFail($id);
        $item->delete();

        if ($cart->items()->count() === 0) {
            $cart->delete();
        }

        return back()->with('info', 'Produk dihapus dari keranjang.');
    }

    public function clear()
    {
        $user = Auth::user();
        $cart = Cart::where('buyer_id', $user->id)->first();
        if ($cart) {
            $cart->items()->delete();
            $cart->delete();
        }

        return back()->with('info', 'Keranjang belanja dikosongkan.');
    }
}
