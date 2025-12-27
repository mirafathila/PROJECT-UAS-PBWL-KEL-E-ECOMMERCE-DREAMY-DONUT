@extends('layouts.admin')

@section('title', 'Detail Pesanan #' . $order->id)
@section('page-title', 'Detail Pesanan')

@section('content')
<div class="max-w-5xl mx-auto py-6">
    
    {{-- Header & Tombol Kembali --}}
    <div class="flex items-center justify-between mb-8">
        <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-2 text-slate-500 hover:text-pink-600 font-bold transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar
        </a>
        <div class="flex items-center gap-3">
            <span class="text-slate-400 font-medium text-sm">Order ID:</span>
            <span class="bg-slate-800 text-white px-4 py-1 rounded-full font-black text-sm italic">#{{ $order->id }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Sisi Kiri: Detail Pelanggan & Update Status --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white border border-pink-50 p-8 rounded-[2.5rem] shadow-sm">
                <h2 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-2">
                    <span class="text-pink-500">👤</span> Pelanggan
                </h2>
                <div class="space-y-4 text-sm">
                    <div>
                        <p class="text-slate-400 uppercase text-[10px] font-bold tracking-widest">Nama Lengkap</p>
                        <p class="font-bold text-slate-700 text-base">{{ $order->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 uppercase text-[10px] font-bold tracking-widest">Alamat Pengiriman</p>
                        <p class="font-bold text-slate-700 leading-relaxed">{{ $order->user->address ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 uppercase text-[10px] font-bold tracking-widest">Waktu Transaksi</p>
                        <p class="font-bold text-slate-700">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>

                <hr class="my-8 border-pink-50">

                {{-- FORM UPDATE STATUS --}}
                <h2 class="text-xl font-black text-slate-800 mb-4">Update Status</h2>
                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <select name="status" class="w-full border-pink-100 bg-pink-50/30 rounded-2xl py-3 px-4 text-sm font-bold text-slate-700 focus:ring-pink-500 focus:border-pink-500">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                        <option value="proses" {{ $order->status == 'proses' ? 'selected' : '' }}>👨‍🍳 Proses</option>
                        <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
                        <option value="dibatalkan" {{ $order->status == 'dibatalkan' ? 'selected' : '' }}>❌ Dibatalkan</option>
                    </select>
                    <button type="submit" class="w-full bg-pink-500 text-white font-black py-4 rounded-2xl shadow-lg shadow-pink-100 hover:bg-pink-600 transition duration-300">
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>

        {{-- Sisi Kanan: Daftar Item (Struk) --}}
        <div class="lg:col-span-2">
            <div class="bg-white border border-pink-50 rounded-[2.5rem] shadow-sm overflow-hidden">
                <div class="p-8 border-b border-pink-50 flex justify-between items-center bg-pink-50/20">
                    <h2 class="text-xl font-black text-slate-800">Item Pesanan</h2>
                    <span class="text-pink-500">🍩</span>
                </div>
                
                <div class="p-0">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-[10px] uppercase tracking-[0.2em] text-slate-400 font-bold">
                                <th class="px-8 py-4">Produk</th>
                                <th class="px-4 py-4 text-center">Qty</th>
                                <th class="px-4 py-4 text-right">Harga</th>
                                <th class="px-8 py-4 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-pink-50">
                            @foreach($order->items as $item)
                            <tr class="text-sm font-bold text-slate-700">
                                <td class="px-8 py-6 flex items-center gap-3">
                                    <div class="w-10 h-10 bg-pink-100 rounded-xl flex items-center justify-center text-lg">🍩</div>
                                    {{ $item->product->name }}
                                </td>
                                <td class="px-4 py-6 text-center text-slate-400">x{{ $item->qty }}</td>
                                <td class="px-4 py-6 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="px-8 py-6 text-right text-pink-600 italic">Rp {{ number_format($item->qty * $item->price, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-800 text-white">
                            <tr>
                                <th colspan="3" class="px-8 py-6 text-right font-medium opacity-80 uppercase tracking-widest text-[10px]">Total Bayar</th>
                                <th class="px-8 py-6 text-right text-xl font-black text-pink-400">
                                    Rp {{ number_format($order->items->sum(fn($i) => $i->qty * $i->price), 0, ',', '.') }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Note Tambahan --}}
            <div class="mt-6 p-6 bg-amber-50 rounded-3xl border border-amber-100 flex items-start gap-3">
                <span class="text-xl">💡</span>
                <div class="text-xs text-amber-700 leading-relaxed">
                    Pastikan status pesanan diubah ke <strong>"Proses"</strong> saat donat mulai dibuat, dan ubah ke <strong>"Selesai"</strong> hanya jika pelanggan sudah menerima pesanannya.
                </div>
            </div>
        </div>

    </div>
</div>
@endsection