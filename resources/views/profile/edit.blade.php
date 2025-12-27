@php
    // Menentukan layout berdasarkan role secara otomatis
    $layout = auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.app';
@endphp

@extends($layout)

@section('title', 'Profil - Dreamy Donut')

{{-- Bagian untuk Admin Layout (jika menggunakan @yield('page-title')) --}}
@section('page-title', 'Pengaturan Profil')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        
        {{-- Header khusus jika User biasa (karena layout app mungkin butuh ini) --}}
        @if(auth()->user()->role !== 'admin')
            <div class="mb-4">
                <h2 class="font-black text-2xl text-slate-800 leading-tight">
                    {{ __('Profil Saya') }}
                </h2>
                <p class="text-slate-500 text-sm">Kelola informasi akun Dreamy Donut Anda.</p>
            </div>
        @endif

        {{-- Form Update Informasi Profil --}}
        <div class="p-4 sm:p-8 bg-white shadow-sm border border-pink-100 sm:rounded-[2rem]">
            <div class="max-w-xl text-pink-600">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        {{-- Form Ganti Password --}}
        <div class="p-4 sm:p-8 bg-white shadow-sm border border-pink-100 sm:rounded-[2rem]">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        {{-- Form Hapus Akun (Gunakan warna merah/rose) --}}
        <div class="p-4 sm:p-8 bg-rose-50 border border-rose-100 shadow-sm sm:rounded-[2rem]">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>

    </div>
</div>
@endsection