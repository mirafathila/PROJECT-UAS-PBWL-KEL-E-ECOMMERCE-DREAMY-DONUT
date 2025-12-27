<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dreamy Donut')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex h-screen bg-rose-50/30">

    {{-- Sidebar --}}
    <aside class="bg-white w-64 shadow-xl flex-shrink-0 flex flex-col border-r border-rose-100">
        <div class="p-6 text-xl font-black border-b border-rose-50 text-pink-600 flex items-center gap-2">
            <span>🍩</span> Dreamy Admin
        </div>
        <nav class="flex-1 p-4 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 rounded-xl font-bold {{ request()->routeIs('admin.dashboard') ? 'bg-pink-500 text-white' : 'text-slate-600 hover:bg-pink-50 hover:text-pink-600' }} transition">
                Dashboard
            </a>
            <a href="{{ route('admin.products.index') }}" class="block px-4 py-2 rounded-xl font-bold {{ request()->routeIs('admin.products.*') ? 'bg-pink-500 text-white' : 'text-slate-600 hover:bg-pink-50 hover:text-pink-600' }} transition">
                Produk Donat
            </a>
            <a href="{{ route('admin.orders.index') }}" class="block px-4 py-2 rounded-xl font-bold {{ request()->routeIs('admin.orders.*') ? 'bg-pink-500 text-white' : 'text-slate-600 hover:bg-pink-50 hover:text-pink-600' }} transition">
                Pesanan
            </a>
            <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 rounded-xl font-bold {{ request()->routeIs('admin.users.*') ? 'bg-pink-500 text-white' : 'text-slate-600 hover:bg-pink-50 hover:text-pink-600' }} transition">
                Data Pelanggan
            </a>
        </nav>
        <div class="p-4 border-t border-rose-50">
            <a href="{{ route('home') }}" class="block px-4 py-2 text-xs font-bold text-center text-pink-400 border border-pink-200 rounded-lg hover:bg-pink-50">
                Lihat Toko &rarr;
            </a>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 flex flex-col overflow-hidden">
        {{-- Navbar --}}
        <header class="bg-white shadow-sm border-b border-rose-50 flex items-center justify-between px-6 h-16">
            <h1 class="text-xl font-black text-slate-800">@yield('page-title', 'Dashboard')</h1>
            <div class="flex items-center space-x-4">
                {{-- Profil Dropdown --}}
                <div class="relative">
                    <button id="profileButton" class="flex items-center space-x-2 focus:outline-none group">
                        <div class="w-8 h-8 rounded-full bg-pink-100 flex items-center justify-center text-pink-600 font-bold border border-pink-200">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <span class="font-bold text-slate-700 group-hover:text-pink-600 transition">{{ auth()->user()->name }}</span>
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div id="profileDropdown" class="absolute right-0 mt-2 w-48 bg-white border border-rose-50 rounded-2xl shadow-xl hidden z-50 overflow-hidden">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-3 text-sm font-bold text-slate-600 hover:bg-pink-50 hover:text-pink-600 transition">Profil Admin</a>
                        <hr class="border-rose-50">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-3 text-sm font-bold text-red-500 hover:bg-red-50 transition">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Content --}}
        <main class="flex-1 overflow-auto p-8">
            @yield('content')
        </main>
    </div>

    {{-- Script Dropdown --}}
    <script>
        const profileButton = document.getElementById('profileButton');
        const profileDropdown = document.getElementById('profileDropdown');

        profileButton.addEventListener('click', (e) => {
            e.stopPropagation();
            profileDropdown.classList.toggle('hidden');
        });

        window.addEventListener('click', function(e) {
            if (!profileButton.contains(e.target)) {
                profileDropdown.classList.add('hidden');
            }
        });
    </script>
</body>
</html>