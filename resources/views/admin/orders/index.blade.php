@extends('layouts.admin')

@section('title', 'Manajemen Pesanan - Dreamy Donut')
@section('page-title', 'Daftar Pesanan 🛍️')

@section('content')
<div class="max-w-6xl mx-auto py-4">
    
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Daftar Pesanan</h1>
            <p class="text-slate-500">Pantau dan kelola semua pesanan donat pelanggan Anda.</p>
        </div>
        <div class="bg-pink-100 text-pink-600 px-4 py-2 rounded-2xl font-bold text-sm border border-pink-200">
            Total: {{ $orders->count() }} Pesanan
        </div>
    </div>

    {{-- ALERT BERHASIL HAPUS --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-100 border border-emerald-200 text-emerald-700 rounded-2xl flex items-center gap-3 font-bold animate-fade-in">
            <span>✅</span> {{ session('success') }}
        </div>
    @endif

    @if($orders->isEmpty())
        <div class="bg-white p-12 rounded-[2.5rem] shadow-sm border border-dashed border-pink-200 text-center">
            <span class="text-5xl">🍩</span>
            <p class="text-slate-500 mt-4 font-medium">Belum ada pesanan yang masuk saat ini.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white border border-pink-50 p-6 rounded-[2rem] shadow-sm hover:shadow-md hover:border-pink-200 transition-all duration-300 group">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                        
                        {{-- Info Kiri: ID & User --}}
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-pink-50 rounded-2xl flex items-center justify-center text-pink-500 font-black text-lg border border-pink-100">
                                #{{ $order->id }}
                            </div>
                            <div>
                                <h3 class="font-black text-slate-800 text-lg group-hover:text-pink-600 transition-colors">
                                    {{ $order->user->name }}
                                </h3>
                                <div class="flex flex-wrap gap-x-4 gap-y-1 mt-1 text-sm text-slate-500">
                                    <span class="flex items-center gap-1">
                                        📍 {{ $order->user->address ?? 'Alamat belum diatur' }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        📅 {{ $order->created_at->format('d M Y, H:i') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Info Kanan: Status & Action --}}
                        <div class="flex items-center gap-3 w-full md:w-auto justify-between md:justify-end border-t md:border-none pt-4 md:pt-0">
                            
                            {{-- Badge Status --}}
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                    'proses' => 'bg-blue-100 text-blue-700 border-blue-200',
                                    'selesai' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                    'dibatalkan' => 'bg-rose-100 text-rose-700 border-rose-200',
                                ];
                                $class = $statusClasses[$order->status] ?? 'bg-gray-100 text-gray-700';
                            @endphp
                            
                            <span class="{{ $class }} px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest border mr-2">
                                {{ $order->status }}
                            </span>

                            <div class="flex items-center gap-2">
                                {{-- Tombol Detail --}}
                                <a href="{{ route('admin.orders.show', $order->id) }}" 
                                   class="inline-flex items-center gap-2 px-5 py-3 bg-slate-800 text-white rounded-2xl font-bold text-sm hover:bg-slate-700 transition-all duration-300 shadow-sm">
                                    Detail
                                </a>

                                {{-- TOMBOL HAPUS --}}
                                <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pesanan ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-3 bg-rose-50 text-rose-500 rounded-2xl hover:bg-rose-500 hover:text-white transition-all duration-300 border border-rose-100 shadow-sm group/btn" title="Hapus Pesanan">
                                        <svg class="w-5 h-5 transition-transform group-hover/btn:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection