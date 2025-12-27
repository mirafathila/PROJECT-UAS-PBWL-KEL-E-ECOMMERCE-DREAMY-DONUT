{{-- resources/views/layouts/navigation.blade.php --}}

<nav x-data="{ open: false }" class="bg-white border-b border-pink-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <div class="flex items-center space-x-8">

                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <span class="text-xl font-bold text-pink-600">
                        Dreamy Donut
                    </span>
                </a>

                <div class="hidden sm:flex space-x-6">

                    <a href="{{ route('home') }}"
                        class="text-sm font-medium text-gray-700 hover:text-pink-600 transition">
                        Home
                    </a>

                    <a href="{{ route('products.index') }}"
                        class="text-sm font-medium text-gray-700 hover:text-pink-600 transition">
                        Produk
                    </a>

                    {{-- KHUSUS USER LOGIN --}}
                    @auth
                        <a href="{{ route('orders.history') }}"
                            class="text-sm font-medium text-gray-700 hover:text-pink-600 transition">
                            Pesanan Saya
                        </a>
                        <a href="{{ route('checkout.index') }}"
                            class="text-sm font-medium text-gray-700 hover:text-pink-600 transition">
                            Checkout
                        </a>
                    @endauth

                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">

                {{-- JIKA SUDAH LOGIN --}}
                @auth
                    <x-dropdown align="right" width="48">

                        {{-- TRIGGER --}}
                        <x-slot:trigger>
                            <button
                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-600 bg-white hover:text-pink-600 focus:outline-none transition">
                                <div>{{ auth()->user()->name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 011.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot:trigger>

                        {{-- CONTENT --}}
                        <x-slot:content>

                            <x-dropdown-link href="{{ route('profile.edit') }}">
                                Profil
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link
                                    :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    Logout
                                </x-dropdown-link>
                            </form>

                        </x-slot:content>

                    </x-dropdown>
                @endauth

                {{-- JIKA BELUM LOGIN --}}
                @guest
                    <div class="flex space-x-4">
                        <a href="{{ route('login') }}"
                            class="text-sm font-medium text-gray-600 hover:text-pink-600 transition">
                            Login
                        </a>

                        <a href="{{ route('register') }}"
                            class="text-sm font-medium text-gray-600 hover:text-pink-600 transition">
                            Register
                        </a>
                    </div>
                @endguest

            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-pink-600 hover:bg-pink-50 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>
</nav>