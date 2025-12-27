<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderAdminController extends Controller
{
    // Tampilkan semua pesanan
    public function index()
    {
        $orders = Order::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.orders.index', compact('orders'));
    }

    // Tampilkan detail pesanan
    public function show($id)
    {
        $order = Order::with('items.product', 'user')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    // Update status pesanan
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $request->validate([
            'status' => 'required|in:pending,proses,selesai,dibatalkan',
        ]);

        $order->status = $request->status;
        $order->save();

        return redirect()->route('admin.orders.show', $id)
                         ->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function destroy($id)
{
    // Cari pesanan berdasarkan ID
    $order = Order::findOrFail($id);

    // Hapus pesanan tersebut
    $order->delete();

    // Kembalikan ke halaman daftar pesanan dengan pesan sukses
    return redirect()->route('admin.orders.index')->with('success', 'Pesanan berhasil dihapus secara permanen.');
}
}
