@extends('layouts.admin')

@section('title', 'Tambah Donat Baru - Dreamy Donut')
@section('page-title', 'Tambah Produk 🍩')

@section('content')
<div class="max-w-4xl mx-auto py-6">
    
    <div class="mb-8">
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-pink-600 font-bold transition group">
            <svg class="w-5 h-5 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Katalog
        </a>
        <h1 class="text-3xl font-black text-slate-800 mt-2">Buat Varian <span class="text-pink-500">Donat Baru</span></h1>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf
        
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white border border-pink-50 p-8 rounded-[2.5rem] shadow-sm">
                {{-- Nama Produk --}}
                <div class="mb-6">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-2 ml-1">Nama Produk</label>
                    <input type="text" name="name" placeholder="Contoh: Strawberry Glaze Dream" 
                           class="w-full border-pink-100 bg-pink-50/20 rounded-2xl py-4 px-6 font-bold text-slate-700 focus:ring-pink-500 focus:border-pink-500 transition" required>
                </div>

                {{-- Deskripsi --}}
                <div class="mb-6">
                    <label class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-2 ml-1">Deskripsi Donat</label>
                    <textarea name="description" rows="5" placeholder="Ceritakan kelezatan donat ini..." 
                              class="w-full border-pink-100 bg-pink-50/20 rounded-3xl py-4 px-6 font-medium text-slate-600 focus:ring-pink-500 focus:border-pink-500 transition"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Harga --}}
                    <div>
                        <label class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-2 ml-1">Harga (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-5 top-1/2 -translate-y-1/2 font-bold text-pink-500">Rp</span>
                            <input type="number" name="price" placeholder="0" 
                                   class="w-full border-pink-100 bg-pink-50/20 rounded-2xl py-4 pl-12 pr-6 font-black text-slate-700 focus:ring-pink-500 focus:border-pink-500 transition" required>
                        </div>
                    </div>
                    {{-- Stok --}}
                    <div>
                        <label class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-2 ml-1">Stok Awal</label>
                        <input type="number" name="stock" placeholder="0" 
                               class="w-full border-pink-100 bg-pink-50/20 rounded-2xl py-4 px-6 font-black text-slate-700 focus:ring-pink-500 focus:border-pink-500 transition" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white border border-pink-50 p-8 rounded-[2.5rem] shadow-sm">
                <label class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-4 ml-1">Foto Produk</label>
                
                {{-- AREA PREVIEW --}}
                <div class="relative group">
                    <div id="image-preview-container" class="aspect-square bg-pink-50 border-2 border-dashed border-pink-200 rounded-[2rem] flex flex-col items-center justify-center text-center p-2 overflow-hidden transition group-hover:border-pink-400">
                        {{-- Tempat gambar muncul --}}
                        <img id="preview-img" src="" class="hidden w-full h-full object-cover rounded-[1.8rem]">
                        
                        {{-- Placeholder (Ikon Kamera) --}}
                        <div id="placeholder-content">
                            <span class="text-4xl mb-2 block">📸</span>
                            <p class="text-xs font-bold text-pink-500 uppercase tracking-tighter">Klik untuk upload</p>
                        </div>
                    </div>
                    <input type="file" name="image" id="image-input" class="absolute inset-0 opacity-0 cursor-pointer" accept="image/*">
                </div>

                <div class="mt-8">
                    <button type="submit" class="w-full bg-pink-500 text-white font-black py-4 rounded-2xl shadow-lg shadow-pink-100 hover:bg-pink-600 transition duration-300">
                        Simpan Produk ✨
                    </button>
                </div>
            </div>
            <div class="bg-amber-50 rounded-3xl p-6 border border-amber-100">
                <h4 class="text-amber-700 font-black text-xs uppercase tracking-widest mb-2 flex items-center gap-2">
                    <span>💡</span> Tips Foto
                </h4>
                <p class="text-xs text-amber-600 leading-relaxed italic">
                    Gunakan foto dengan background terang agar tampilan donat terlihat lebih menggugah selera pelanggan!
                </p>
            </div>
        </div>
    </form>
</div>

{{-- SCRIPT LIVE PREVIEW --}}
<script>
    const imageInput = document.getElementById('image-input');
    const previewImg = document.getElementById('preview-img');
    const placeholderContent = document.getElementById('placeholder-content');

    imageInput.onchange = evt => {
        const [file] = imageInput.files;
        if (file) {
            previewImg.src = URL.createObjectURL(file);
            previewImg.classList.remove('hidden');
            placeholderContent.classList.add('hidden');
        }
    }
</script>
@endsection