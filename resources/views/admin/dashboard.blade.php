@extends('layouts.admin')

@section('title', 'Admin Dashboard - Dreamy Donut')
@section('page-title', 'Ringkasan Toko 🍩')

@section('content')

{{-- SUMMARY UTAMA --}}
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">

    <a href="{{ route('admin.products.index') }}"
       class="bg-gradient-to-br from-pink-400 to-pink-500 text-white p-6 rounded-[2rem] shadow-lg shadow-pink-100 hover:scale-105 transition duration-300">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="font-bold opacity-90 uppercase text-xs tracking-widest">Koleksi Donat</h2>
                <p class="text-4xl font-black mt-1">{{ $productCount }}</p>
                <p class="text-xs mt-2 italic opacity-80">Varian rasa tersedia</p>
            </div>
            <span class="text-3xl">🍩</span>
        </div>
    </a>

    <a href="{{ route('admin.orders.index') }}"
       class="bg-gradient-to-br from-rose-400 to-rose-500 text-white p-6 rounded-[2rem] shadow-lg shadow-rose-100 hover:scale-105 transition duration-300">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="font-bold opacity-90 uppercase text-xs tracking-widest">Total Pesanan</h2>
                <p class="text-4xl font-black mt-1">{{ $orderCount }}</p>
                <p class="text-xs mt-2 italic opacity-80">Pesanan masuk hari ini</p>
            </div>
            <span class="text-3xl">🛍️</span>
        </div>
    </a>

    <a href="{{ route('admin.users.index') }}"
       class="bg-gradient-to-br from-orange-300 to-orange-400 text-white p-6 rounded-[2rem] shadow-lg shadow-orange-100 hover:scale-105 transition duration-300">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="font-bold opacity-90 uppercase text-xs tracking-widest">Pelanggan Setia</h2>
                <p class="text-4xl font-black mt-1">{{ $userCount }}</p>
                <p class="text-xs mt-2 italic opacity-80">Member terdaftar</p>
            </div>
            <span class="text-3xl">✨</span>
        </div>
    </a>

</div>

{{-- STATUS + PENDAPATAN --}}
<div class="mt-10">
    <h3 class="text-lg font-black text-slate-700 mb-6 flex items-center gap-2">
        <span class="w-8 h-1 bg-pink-500 rounded-full"></span>
        Status Pesanan & Pendapatan
    </h3>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">

    @php
        $statuses = [
            'pending'    => ['color' => 'bg-amber-100 text-amber-700 border-amber-200', 'icon' => '⏳'],
            'proses'     => ['color' => 'bg-blue-100 text-blue-700 border-blue-200', 'icon' => '👨‍🍳'],
            'selesai'    => ['color' => 'bg-emerald-100 text-emerald-700 border-emerald-200', 'icon' => '✅'],
            'dibatalkan' => ['color' => 'bg-rose-100 text-rose-700 border-rose-200', 'icon' => '❌']
        ];
    @endphp

    @foreach ($statuses as $status => $style)
        <a href="{{ route('admin.orders.index', ['status' => $status]) }}"
           class="{{ $style['color'] }} border p-6 rounded-[1.5rem] shadow-sm hover:shadow-md transition group">
            <div class="flex justify-between items-center mb-4">
                <h2 class="capitalize font-black tracking-wide">{{ $status }}</h2>
                <span class="text-xl group-hover:bounce transition">{{ $style['icon'] }}</span>
            </div>

            <div class="flex items-end justify-between">
                <div>
                    <p class="text-2xl font-black">
                        {{ $statusCount[$status] ?? 0 }}
                    </p>
                    <p class="text-[10px] uppercase font-bold opacity-60">Pesanan</p>
                </div>
                
                <div class="text-right">
                    <p class="text-sm font-bold">
                        Rp {{ number_format($revenue[$status] ?? 0, 0, ',', '.') }}
                    </p>
                    <p class="text-[10px] uppercase font-bold opacity-60">Total</p>
                </div>
            </div>
        </a>
    @endforeach

    </div>
</div>

@endsection