@extends('layouts.app')

@section('title', 'Selesaikan Pesanan - Dreamy Donut')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-10">

    <div class="mb-8">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">Checkout 🛍️</h2>
        <p class="text-slate-500 font-medium italic">Satu langkah lagi menuju kelezatan donat impianmu.</p>
    </div>

    @if(empty($cart))
        <div class="bg-white rounded-[2.5rem] p-12 text-center border-2 border-dashed border-pink-100">
            <span class="text-6xl block mb-4">🛒</span>
            <p class="text-slate-400 font-bold uppercase tracking-widest">Keranjangmu masih kosong nih.</p>
            <a href="{{ route('products.index') }}" class="inline-block mt-4 text-pink-500 font-black hover:underline">Ayo cari donat dulu!</a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- Sisi Kiri: Daftar Pesanan --}}
            <div class="lg:col-span-2 space-y-4">
                <div class="bg-white rounded-[2rem] shadow-sm border border-pink-50 overflow-hidden">
                    <div class="bg-pink-50/50 px-6 py-4 border-b border-pink-50">
                        <h3 class="text-[10px] font-black text-pink-600 uppercase tracking-[0.2em]">Ringkasan Produk</h3>
                    </div>
                    
                    <div class="divide-y divide-pink-50">
                        @php $total = 0; @endphp
                        @foreach($cart as $item)
                            @php 
                                $subtotal = $item['price'] * $item['qty']; 
                                $total += $subtotal; 
                            @endphp
                            <div class="p-6 flex items-center justify-between group transition-colors hover:bg-pink-50/10">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-pink-100 rounded-full flex items-center justify-center text-xl shadow-sm border-2 border-white">
                                        🍩
                                    </div>
                                    <div>
                                        <h4 class="font-black text-slate-800">{{ $item['name'] }}</h4>
                                        <p class="text-xs text-slate-400 font-bold italic">Rp {{ number_format($item['price'], 0, ',', '.') }} x {{ $item['qty'] }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-black text-slate-700">Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Info Pengiriman (Opsional/Visual) --}}
                <div class="bg-amber-50 rounded-2xl p-6 border border-amber-100 flex gap-4 items-start">
                    <span class="text-2xl">📍</span>
                    <div>
                        <h4 class="text-xs font-black text-amber-700 uppercase tracking-widest mb-1">Alamat Pengiriman</h4>
                        <p class="text-sm text-amber-600 font-medium">{{ Auth::user()->address ?? 'Alamat belum diatur' }}</p>
                    </div>
                </div>
            </div>

            {{-- Sisi Kanan: Total & Tombol Bayar --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-[2rem] shadow-lg shadow-pink-100/50 border border-pink-100 p-8 sticky top-10 text-center">
                    <p class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Total Pembayaran</p>
                    <h3 class="text-3xl font-black text-pink-500 mb-6 tracking-tight">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </h3>

                    <form action="{{ route('order.store') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-slate-800 text-white font-black py-4 rounded-2xl shadow-lg hover:bg-pink-600 hover:-translate-y-1 transition duration-300 uppercase tracking-widest text-xs flex items-center justify-center gap-2">
                            <span>💳</span> Buat Pesanan
                        </button>
                    </form>

                    <div class="mt-6 pt-6 border-t border-pink-50">
                        <div class="flex items-center justify-center gap-2 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04kM12 21.355r 11.955-11.955 0 01-8.618-3.04A11.955 11.955 0 0112 2.944a11.955 11.955 0 018.618 3.04z"></path></svg>
                            <span class="text-[9px] font-black uppercase tracking-[0.2em]">Pembayaran Aman</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    @endif

</div>
@endsection