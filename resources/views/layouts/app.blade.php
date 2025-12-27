<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dreamy Donut - Manisnya Mimpi')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-rose-50/30 text-slate-800">

    <div class="min-h-screen">
        @include('layouts.navigation')

        {{-- Page Content --}}
        <main class="py-8">
            {{-- Alert Success/Error untuk transaksi donat --}}
            <div class="max-w-7xl mx-auto px-6">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-700 rounded-2xl font-bold flex items-center gap-3">
                        🍩 <span>{{ session('success') }}</span>
                    </div>
                @endif
            </div>

            {{-- Untuk Blade biasa --}}
            @yield('content')

            {{-- Untuk Laravel Breeze --}}
            {{ $slot ?? '' }}
        </main>

        {{-- Footer Sederhana --}}
        <footer class="py-10 text-center text-slate-400 text-sm">
            <p>&copy; {{ date('Y') }} <strong>Dreamy Donut</strong>. Made with sugar and love. ✨</p>
        </footer>
    </div>

</body>
</html>