@extends('layouts.app')

@section('title', 'Dreamy Donut - Manisnya Mimpi di Setiap Gigitan')

@section('content')
<div class="max-w-7xl mx-auto px-6">

    {{-- ================= HERO SECTION ================= --}}
    <div class="text-center py-24">
        <h1 class="text-4xl md:text-6xl font-black leading-tight text-slate-800">
            Selamat Datang di
            <span class="text-pink-500">Dreamy Donut</span>
        </h1>

        <p class="mt-6 text-gray-600 max-w-2xl mx-auto text-lg leading-relaxed">
            Nikmati sensasi donat premium yang lembut dengan berbagai pilihan topping unik. 
            <strong>Dreamy Donut</strong> menghadirkan kebahagiaan di setiap gigitan, dibuat dengan bahan pilihan 
            dan penuh cinta setiap harinya.
        </p>

        <div class="mt-10 flex flex-wrap justify-center gap-4">

            <a href="{{ route('products.index') }}"
                class="px-8 py-4 bg-pink-500 text-white rounded-2xl font-bold hover:bg-pink-600 transition shadow-lg shadow-pink-200 transform hover:-translate-y-1">
                🍩 Pilih Donat Favorit
            </a>

            @guest
                <a href="{{ route('login') }}"
                    class="px-8 py-4 border-2 border-pink-500 text-pink-500 rounded-2xl font-bold hover:bg-pink-50 transition transform hover:-translate-y-1">
                    ✨ Login untuk Memesan
                </a>
            @endguest

            @auth
                <a href="{{ route('checkout.index') }}"
                    class="px-8 py-4 border-2 border-rose-500 text-rose-500 rounded-2xl font-bold hover:bg-rose-50 transition transform hover:-translate-y-1">
                    🛒 Checkout Sekarang
                </a>
            @endauth

        </div>
    </div>

    {{-- ================= KEUNGGULAN ================= --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pb-24">

        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-pink-50 hover:shadow-xl hover:shadow-pink-100/50 transition duration-300 text-center">
            <div class="text-5xl mb-6">👨‍🍳</div>
            <h3 class="text-xl font-bold mb-3 text-slate-800">Freshly Baked</h3>
            <p class="text-sm text-gray-500 leading-relaxed">
                Donat kami dibuat setiap pagi secara mendadak (Freshly Baked) untuk memastikan 
                kelembutan dan rasa yang tetap terjaga hingga ke tangan Anda.
            </p>
        </div>

        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-pink-50 hover:shadow-xl hover:shadow-pink-100/50 transition duration-300 text-center">
            <div class="text-5xl mb-6">🍓</div>
            <h3 class="text-xl font-bold mb-3 text-slate-800">Topping Premium</h3>
            <p class="text-sm text-gray-500 leading-relaxed">
                Menggunakan cokelat Belgia, buah asli, dan bahan topping kualitas tinggi lainnya 
                yang tidak akan Anda temukan di toko donat biasa.
            </p>
        </div>

        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-pink-50 hover:shadow-xl hover:shadow-pink-100/50 transition duration-300 text-center">
            <div class="text-5xl mb-6">🎁</div>
            <h3 class="text-xl font-bold mb-3 text-slate-800">Hampers Cantik</h3>
            <p class="text-sm text-gray-500 leading-relaxed">
                Kemasan eksklusif yang sangat cocok dijadikan hadiah untuk orang tersayang, 
                acara ulang tahun, hingga bingkisan kantor.
            </p>
        </div>

    </div>

    {{-- ================= INFO TAMBAHAN ================= --}}
    <div class="bg-rose-50 rounded-[3rem] p-12 mb-24 relative overflow-hidden">
        {{-- Dekorasi Bulat --}}
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-rose-100 rounded-full opacity-50"></div>
        
        <h2 class="text-3xl font-black text-center mb-10 text-rose-700 relative z-10">
            Mengapa Dreamy Donut?
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center relative z-10">
            <div class="group">
                <div class="text-4xl mb-3 transform group-hover:scale-125 transition">🍯</div>
                <p class="font-bold text-rose-900">100% Halal</p>
            </div>
            <div class="group">
                <div class="text-4xl mb-3 transform group-hover:scale-125 transition">☁️</div>
                <p class="font-bold text-rose-900">Tekstur Selembut Awan</p>
            </div>
            <div class="group">
                <div class="text-4xl mb-3 transform group-hover:scale-125 transition">🎨</div>
                <p class="font-bold text-rose-900">Varian Rasa Unik</p>
            </div>
            <div class="group">
                <div class="text-4xl mb-3 transform group-hover:scale-125 transition">🛵</div>
                <p class="font-bold text-rose-900">Pengiriman Instan</p>
            </div>
        </div>
    </div>

</div>
@endsection