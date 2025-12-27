<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    // Tambah produk ke keranjang
public function add(Request $request, $id)
{
    $request->validate([
        'qty' => 'required|integer|min:1'
    ]);

    $product = Product::findOrFail($id);
    $qtyRequest = $request->qty;

    $cart = session()->get('cart', []);
    $qtyInCart = $cart[$id]['qty'] ?? 0;

    // VALIDASI STOK TOTAL
    if ($qtyInCart + $qtyRequest > $product->stock) {
        return redirect()->back()->with(
            'error',
            'Jumlah melebihi stok tersedia'
        );
    }

    if (isset($cart[$id])) {
        $cart[$id]['qty'] += $qtyRequest;
    } else {
        $cart[$id] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'qty' => $qtyRequest
        ];
    }

    session()->put('cart', $cart);

    return redirect()->back()->with(
        'success',
        'Produk berhasil ditambahkan ke keranjang'
    );
}
    // Tampilkan halaman keranjang
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    // Hapus produk dari keranjang
    public function remove($id)
    {
        $cart = session()->get('cart', []);
        if(isset($cart[$id])){
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Produk dihapus dari keranjang!');
    }
}
