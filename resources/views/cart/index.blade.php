@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-10">

    <h2 class="text-2xl font-bold mb-6">Keranjang Belanja</h2>

    @if(empty($cart))
        <p class="text-gray-500">Keranjang kosong</p>
    @else
        <table class="w-full border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 border">Produk</th>
                    <th class="p-3 border">Harga</th>
                    <th class="p-3 border">Qty</th>
                    <th class="p-3 border">Subtotal</th>
                    <th class="p-3 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($cart as $item)
                    @php $subtotal = $item['price'] * $item['qty']; $total += $subtotal; @endphp
                    <tr class="text-center">
                        <td class="p-3 border">{{ $item['name'] }}</td>
                        <td class="p-3 border">Rp {{ number_format($item['price']) }}</td>
                        <td class="p-3 border">{{ $item['qty'] }}</td>
                        <td class="p-3 border">Rp {{ number_format($subtotal) }}</td>
                        <td class="p-3 border">
                            <form action="{{ route('cart.remove', $item['product_id']) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6 text-right">
            <h3 class="text-xl font-bold">Total: Rp {{ number_format($total) }}</h3>
            <a href="{{ route('checkout') }}" class="mt-3 inline-block bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
                Checkout
            </a>
        </div>
    @endif

</div>
@endsection
