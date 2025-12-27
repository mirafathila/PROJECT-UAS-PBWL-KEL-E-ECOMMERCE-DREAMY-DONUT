@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-10">
    <h1 class="text-3xl font-bold mb-6">Detail Pesanan #{{ $order->id }}</h1>

    <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
    <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>

    <h2 class="text-2xl font-semibold mt-6 mb-2">Item Pesanan</h2>
    <table class="w-full border-collapse border">
        <thead>
            <tr class="bg-gray-100">
                <th class="border px-4 py-2">Nama Produk</th>
                <th class="border px-4 py-2">Qty</th>
                <th class="border px-4 py-2">Harga</th>
                <th class="border px-4 py-2">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td class="border px-4 py-2">{{ $item->product->name }}</td>
                <td class="border px-4 py-2">{{ $item->qty }}</td>
                <td class="border px-4 py-2">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="border px-4 py-2">Rp {{ number_format($item->qty * $item->price, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="bg-gray-100">
                <th colspan="3" class="border px-4 py-2 text-right">Total</th>
                <th class="border px-4 py-2">
                    Rp {{ number_format($order->items->sum(fn($i) => $i->qty * $i->price), 0, ',', '.') }}
                </th>
            </tr>
        </tfoot>
    </table>

    <div class="mt-6">
        <a href="{{ route('orders.history') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition">
            Kembali
        </a>
    </div>
</div>
@endsection
