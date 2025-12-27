@extends('layouts.app')

@section('title', 'Katalog Donat')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-10">
    <div class="text-center mb-12">
        <h2 class="text-4xl font-black text-slate-800 tracking-tight">
            Pilih <span class="text-pink-500">Donat Favoritmu</span> 🍩
        </h2>
        <p class="text-slate-500 mt-2 font-medium">Temukan kebahagiaan dalam setiap gigitan manis.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8">

        @forelse($products as $product)
            <div class="bg-white rounded-[2.5rem] border border-pink-50 shadow-sm hover:shadow-xl hover:-translate-y-2 transition duration-300 flex flex-col overflow-hidden group">

                {{-- AREA GAMBAR (UKURAN IDEAL PERSEGI) --}}
                <div class="relative aspect-square bg-pink-50 flex items-center justify-center overflow-hidden">
                    @if($product->image)
                        <img
                            src="{{ asset('storage/'.$product->image) }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                        >
                    @else
                        <div class="text-pink-200 text-6xl italic font-black">🍩</div>
                    @endif
                    
                    {{-- Badge Harga Floating --}}
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-4 py-1.5 rounded-full shadow-sm">
                        <span class="text-pink-600 font-black text-sm">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- BODY --}}
                <div class="p-6 flex flex-col flex-1">
                    <h3 class="text-xl font-black text-slate-800 leading-tight mb-2">
                        {{ $product->name }}
                    </h3>

                    @if($product->description)
                        <p class="text-xs text-slate-500 line-clamp-2 mb-4 font-medium leading-relaxed italic">
                            "{{ $product->description }}"
                        </p>
                    @endif

                    <div class="mt-auto">
                        <div class="flex items-center justify-between mb-4 bg-slate-50 p-2 rounded-xl">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Persediaan</span>
                            <span class="text-xs font-bold text-slate-700 mr-2">{{ $product->stock }} Pcs</span>
                        </div>

                        {{-- FORM CART --}}
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            @if($product->stock > 0)
                                <div class="flex gap-2">
                                    <input
                                        type="number"
                                        name="qty"
                                        min="1"
                                        max="{{ $product->stock }}"
                                        value="1"
                                        class="w-16 border-pink-100 bg-pink-50/30 rounded-xl px-2 py-2 text-center text-sm font-black text-pink-600 focus:ring-pink-500 focus:border-pink-500"
                                        required
                                    >
                                    <button
                                        type="submit"
                                        class="flex-1 bg-pink-500 text-white text-xs font-black px-4 py-3 rounded-xl hover:bg-pink-600 shadow-lg shadow-pink-100 transition flex items-center justify-center gap-2 uppercase tracking-tighter"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                                        Keranjang
                                    </button>
                                </div>
                            @else
                                <button
                                    disabled
                                    class="w-full bg-slate-100 text-slate-400 text-xs font-black px-4 py-3 rounded-xl cursor-not-allowed uppercase tracking-widest"
                                >
                                    Stok Habis 
                                </button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>

        @empty
            <div class="col-span-full py-20 text-center bg-white rounded-[3rem] border-2 border-dashed border-pink-100">
                <span class="text-6xl block mb-4">🏠</span>
                <p class="text-slate-400 font-bold uppercase tracking-widest">Dapur kami sedang menyiapkan menu baru.</p>
            </div>
        @endforelse

    </div>
</div>

@endsection