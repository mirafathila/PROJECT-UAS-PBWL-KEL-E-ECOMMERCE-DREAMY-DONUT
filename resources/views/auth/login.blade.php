<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">
            Selamat <span class="text-pink-500">Datang!</span> 🍩
        </h2>
        <p class="text-slate-500 mt-2 font-medium">Silakan masuk untuk mulai memesan donat impianmu.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-1 ml-1">Email</label>
            <input 
                id="email" 
                type="email" 
                name="email" 
                :value="old('email')" 
                required 
                autofocus 
                autocomplete="username"
                placeholder="masukkan email anda"
                class="w-full border-pink-100 bg-pink-50/30 rounded-2xl py-3 px-4 font-bold text-slate-700 focus:ring-pink-500 focus:border-pink-500 transition placeholder-slate-300"
            >
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="block text-sm font-black text-slate-700 uppercase tracking-widest mb-1 ml-1">Password</label>
            <input 
                id="password" 
                type="password" 
                name="password" 
                required 
                autocomplete="current-password"
                placeholder="••••••••"
                class="w-full border-pink-100 bg-pink-50/30 rounded-2xl py-3 px-4 font-bold text-slate-700 focus:ring-pink-500 focus:border-pink-500 transition placeholder-slate-300"
            >
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded-lg border-pink-200 text-pink-500 shadow-sm focus:ring-pink-500"
                    name="remember"
                >
                <span class="ms-2 text-xs font-bold text-slate-500 uppercase tracking-tighter">
                    {{ __('Ingat Saya') }}
                </span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-xs font-bold text-pink-400 hover:text-pink-600 transition" href="{{ route('password.request') }}">
                    {{ __('Lupa Password?') }}
                </a>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-pink-500 text-white font-black py-4 rounded-2xl shadow-lg shadow-pink-100 hover:bg-pink-600 hover:-translate-y-1 transition duration-300 uppercase tracking-widest text-sm">
                {{ __('Masuk Sekarang ✨') }}
            </button>
        </div>

        <div class="text-center mt-6">
            <p class="text-sm text-slate-500 font-medium">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-pink-500 font-black hover:underline">
                    Daftar di sini
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>