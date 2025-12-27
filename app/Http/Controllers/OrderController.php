<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // Simpan pesanan dari keranjang
    public function store()
    {
        $cart = session()->get('cart');

        if (empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang kosong!');
        }

        // ✅ VALIDASI ALAMAT USER
        if (!Auth::user()->address) {
            return redirect()->back()->with('error', 'Alamat pengiriman belum diisi.');
        }

        DB::beginTransaction();

        try {
            // ✅ SIMPAN ORDER + ALAMAT
            $order = Order::create([
                'user_id' => Auth::id(),
                'shipping_address' => Auth::user()->address,
                'status' => 'pending'
            ]);

            foreach ($cart as $item) {
                $product = Product::findOrFail($item['product_id']);

                // CEK STOK TERAKHIR
                if ($item['qty'] > $product->stock) {
                    DB::rollBack();
                    return redirect()->back()
                        ->with('error', 'Stok ' . $product->name . ' tidak mencukupi');
                }

                // SIMPAN ITEM ORDER
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'price' => $item['price']
                ]);

                // KURANGI STOK
                $product->decrement('stock', $item['qty']);
            }

            // HAPUS KERANJANG
            session()->forget('cart');

            DB::commit();

            return redirect()->route('user.orders')
                ->with('success', 'Checkout berhasil');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat checkout');
        }
    }

    // Riwayat pesanan user
    public function history()
    {
        $orders = Order::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.history', compact('orders'));
    }

    // Detail pesanan
    public function show($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }
}
