@extends('layouts.admin')

@section('title', 'Manajemen User - Dreamy Donut')
@section('page-title', 'Daftar Pelanggan 👥')

@section('content')
<div class="max-w-6xl mx-auto py-4">
    
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Data Pengguna</h1>
            <p class="text-slate-500 font-medium">Kelola data pelanggan dan hak akses sistem.</p>
        </div>
        <div class="bg-amber-100 text-amber-700 px-5 py-2 rounded-2xl font-bold text-sm border border-amber-200 shadow-sm flex items-center gap-2">
            <span>✨</span> Total {{ $users->count() }} User
        </div>
    </div>

    <div class="bg-white shadow-sm border border-pink-50 rounded-[2.5rem] overflow-hidden transition hover:shadow-md">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-pink-50/50 text-[10px] uppercase tracking-[0.2em] text-pink-600 font-black">
                        <th class="px-8 py-5 border-b border-pink-50 text-center w-20">No</th>
                        <th class="px-6 py-5 border-b border-pink-50">Nama & Email</th>
                        <th class="px-6 py-5 border-b border-pink-50">Alamat Pengiriman</th>
                        <th class="px-8 py-5 border-b border-pink-50 text-center">Status Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pink-50">
                    @foreach($users as $user)
                    <tr class="hover:bg-pink-50/20 transition-colors group">
                        <td class="px-8 py-5 text-center">
                            <span class="font-bold text-slate-400 group-hover:text-pink-500 transition-colors">
                                {{ $loop->iteration }}
                            </span>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-4">
                                {{-- Avatar Inisial --}}
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-400 to-pink-500 flex items-center justify-center text-white font-black text-sm shadow-sm">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-black text-slate-800 text-base leading-none">{{ $user->name }}</p>
                                    <p class="text-xs text-slate-400 mt-1">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-start gap-2 max-w-xs">
                                <span class="text-slate-300">📍</span>
                                <p class="text-sm font-bold text-slate-600 italic">
                                    {{ $user->address ?? 'Belum mengisi alamat' }}
                                </p>
                            </div>
                        </td>
                        <td class="px-8 py-5 text-center">
                            @if($user->role === 'admin')
                                <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-slate-800 text-pink-400 text-[10px] font-black uppercase tracking-wider border border-slate-700 shadow-sm">
                                    <span class="w-1.5 h-1.5 rounded-full bg-pink-400 animate-pulse"></span>
                                    Administrator
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-pink-100 text-pink-600 text-[10px] font-black uppercase tracking-wider border border-pink-200">
                                    Pelanggan
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        {{-- Footer Tabel --}}
        <div class="bg-pink-50/30 px-8 py-4 text-center">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                Data sinkron dengan database utama Dreamy Donut
            </p>
        </div>
    </div>
</div>
@endsection