@extends('layouts.app')

@section('title', 'Pesan Produk')

@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow">

    <h1 class="text-2xl font-bold mb-6">Form Pesanan</h1>

    <form method="POST" action="{{ route('order.store') }}">
        @csrf

        <div class="mb-4">
            <label class="block mb-1 font-medium">Produk</label>
            <input type="text" name="product_name" value="{{ $name }}"
                class="w-full border rounded px-3 py-2" readonly>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Harga</label>
            <input type="text" value="Rp {{ number_format($price) }}"
                class="w-full border rounded px-3 py-2 bg-gray-100" readonly>
            <input type="hidden" name="price" value="{{ $price }}">
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Jumlah</label>
            <input type="number" name="quantity" min="1"
                class="w-full border rounded px-3 py-2" required>
        </div>

        <button
            class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700">
            Buat Pesanan
        </button>

    </form>

</div>
@endsection
