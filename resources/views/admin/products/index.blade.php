@extends('layouts.admin')

@section('title', 'Katalog Donat - Dreamy Donut')
@section('page-title', 'Manajemen Produk 🍩')

@section('content')
<div class="max-w-6xl mx-auto">
    
    {{-- Header & Tombol Tambah --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Katalog Produk</h1>
            <p class="text-slate-500 font-medium">Tambah, edit, atau hapus varian donat favorit pelanggan.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" 
           class="inline-flex items-center justify-center gap-2 bg-pink-500 text-white px-6 py-3 rounded-2xl font-black shadow-lg shadow-pink-100 hover:bg-pink-600 hover:-translate-y-1 transition-all duration-300">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
            Tambah Donat Baru
        </a>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-100 border border-emerald-200 text-emerald-700 rounded-2xl flex items-center gap-3 font-bold animate-bounce">
            <span>✅</span> {{ session('success') }}
        </div>
    @endif

    {{-- Tabel Produk --}}
    <div class="bg-white border border-pink-50 rounded-[2.5rem] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-pink-50/50 text-[10px] uppercase tracking-[0.2em] text-pink-600 font-black">
                        <th class="px-8 py-5 border-b border-pink-50 w-20 text-center">No</th>
                        <th class="px-6 py-5 border-b border-pink-50">Produk</th>
                        <th class="px-6 py-5 border-b border-pink-50 text-right">Harga</th>
                        <th class="px-6 py-5 border-b border-pink-50 text-center">Stok</th>
                        <th class="px-8 py-5 border-b border-pink-50 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pink-50">
                    @foreach($products as $product)
                    <tr class="hover:bg-pink-50/20 transition-colors group">
                        <td class="px-8 py-6 text-center font-bold text-slate-400">
                            {{ $loop->iteration }}
                        </td>
                        <td class="px-6 py-6">
                            <div class="flex items-center gap-4">
                                {{-- Preview Gambar Bulat --}}
                                <div class="w-16 h-16 rounded-full overflow-hidden border-4 border-white shadow-md flex-shrink-0">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                    @else
                                        <div class="w-full h-full bg-pink-100 flex items-center justify-center text-2xl">🍩</div>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-black text-slate-800 text-lg leading-tight">{{ $product->name }}</p>
                                    <p class="text-xs text-pink-400 font-bold mt-1 uppercase tracking-tighter">Varian Spesial</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-6 text-right">
                            <span class="font-black text-slate-700">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-6 text-center">
                            @if($product->stock <= 5)
                                <span class="bg-rose-100 text-rose-600 px-3 py-1 rounded-lg font-black text-xs border border-rose-200">
                                    Hampir Habis: {{ $product->stock }}
                                </span>
                            @else
                                <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-lg font-black text-xs">
                                    {{ $product->stock }} pcs
                                </span>
                            @endif
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center justify-center gap-2">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('admin.products.edit', $product->id) }}" 
                                   class="p-2.5 bg-amber-50 text-amber-600 rounded-xl hover:bg-amber-500 hover:text-white transition-all shadow-sm border border-amber-100">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus donat {{ $product->name }} dari katalog?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2.5 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-500 hover:text-white transition-all shadow-sm border border-rose-100">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection