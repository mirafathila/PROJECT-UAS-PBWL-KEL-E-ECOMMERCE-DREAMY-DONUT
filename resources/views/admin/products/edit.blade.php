@extends('layouts.admin')

@section('title', 'Edit Donat - Dreamy Donut')
@section('page-title', 'Edit Produk 🍩')

@section('content')
<div class="max-w-4xl mx-auto py-6">
    
    {{-- Header & Tombol Kembali --}}
    <div class="mb-8">
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-pink-600 font-bold transition group">
            <svg class="w-5 h-5 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Katalog
        </a>
        <h1 class="text-3xl font-black text-slate-800 mt-2">Ubah Varian <span class="text-pink-500">Donat</span></h1>
        <p class="text-slate-400 text-sm italic">ID Produk: #{{ $product->id }}</p>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf
        @method('PUT')
        
        {{-- Sisi Kiri: Form Detail --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white border border-pink-50 p-8 rounded-[2.5rem] shadow-sm">
                
                {{-- Nama Produk --}}
                <div class="mb-6">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-2 ml-1">Nama Produk</label>
                    <input type="text" name="name" value="{{ $product->name }}" 
                           class="w-full border-pink-100 bg-pink-50/20 rounded-2xl py-4 px-6 font-bold text-slate-700 focus:ring-pink-500 focus:border-pink-500 transition" required>
                </div>

                {{-- Deskripsi --}}
                <div class="mb-6">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-2 ml-1">Deskripsi Donat</label>
                    <textarea name="description" rows="5" 
                              class="w-full border-pink-100 bg-pink-50/20 rounded-3xl py-4 px-6 font-medium text-slate-600 focus:ring-pink-500 focus:border-pink-500 transition">{{ $product->description }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Harga --}}
                    <div>
                        <label class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-2 ml-1">Harga (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-5 top-1/2 -translate-y-1/2 font-bold text-pink-500">Rp</span>
                            <input type="number" name="price" value="{{ $product->price }}" 
                                   class="w-full border-pink-100 bg-pink-50/20 rounded-2xl py-4 pl-12 pr-6 font-black text-slate-700 focus:ring-pink-500 focus:border-pink-500 transition" required>
                        </div>
                    </div>

                    {{-- Stok --}}
                    <div>
                        <label class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-2 ml-1">Stok Tersedia</label>
                        <input type="number" name="stock" value="{{ $product->stock }}" 
                               class="w-full border-pink-100 bg-pink-50/20 rounded-2xl py-4 px-6 font-black text-slate-700 focus:ring-pink-500 focus:border-pink-500 transition" required>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sisi Kanan: Foto & Simpan --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white border border-pink-50 p-8 rounded-[2.5rem] shadow-sm text-center">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-4 text-left ml-1">Foto Saat Ini</label>
                
                {{-- Preview Gambar Lama --}}
                <div class="relative mb-6 mx-auto w-40 h-40 group">
                    <div class="w-full h-full rounded-full border-4 border-pink-100 overflow-hidden shadow-inner bg-pink-50">
                        @if($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-4xl">🍩</div>
                        @endif
                    </div>
                    <div class="absolute -bottom-2 -right-2 bg-white p-2 rounded-full shadow-md text-pink-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="relative">
                        <label class="block text-[10px] font-black text-pink-400 uppercase tracking-[0.2em] mb-2">Ganti Foto Baru</label>
                        <input type="file" name="image" class="text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-pink-50 file:text-pink-600 hover:file:bg-pink-100 cursor-pointer" accept="image/*">
                    </div>

                    <hr class="border-pink-50 my-4">

                    <button type="submit" class="w-full bg-emerald-500 text-white font-black py-4 rounded-2xl shadow-lg shadow-emerald-100 hover:bg-emerald-600 hover:-translate-y-1 transition duration-300 flex items-center justify-center gap-2">
                        <span>💾</span> Simpan Perubahan
                    </button>
                    
                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">
                        Perubahan akan langsung diterapkan di katalog toko.
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection