<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">
            Gabung <span class="text-pink-500">Member!</span> ✨
        </h2>
        <p class="text-slate-500 mt-2 font-medium">Buat akun untuk mulai kumpulkan poin dan nikmati donat manis kami.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-[10px] font-black text-slate-700 uppercase tracking-[0.2em] mb-1 ml-1">Nama Lengkap</label>
            <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                placeholder="Nama Anda"
                class="w-full border-pink-100 bg-pink-50/30 rounded-2xl py-3 px-4 font-bold text-slate-700 focus:ring-pink-500 focus:border-pink-500 transition placeholder-slate-300">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <label for="address" class="block text-[10px] font-black text-slate-700 uppercase tracking-[0.2em] mb-1 ml-1">Alamat Lengkap</label>
            <textarea id="address" name="address" rows="2" required placeholder="Alamat pengiriman donat..."
                class="w-full border-pink-100 bg-pink-50/30 rounded-2xl py-3 px-4 font-medium text-slate-700 focus:ring-pink-500 focus:border-pink-500 transition placeholder-slate-300">{{ old('address') }}</textarea>
            <x-input-error :messages="$errors->get('address')" class="mt-2" />
        </div>

        <div>
            <label for="email" class="block text-[10px] font-black text-slate-700 uppercase tracking-[0.2em] mb-1 ml-1">Email</label>
            <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username"
                placeholder="email@contoh.com"
                class="w-full border-pink-100 bg-pink-50/30 rounded-2xl py-3 px-4 font-bold text-slate-700 focus:ring-pink-500 focus:border-pink-500 transition placeholder-slate-300">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-[10px] font-black text-slate-700 uppercase tracking-[0.2em] mb-1 ml-1">Password</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                    placeholder="••••••••"
                    class="w-full border-pink-100 bg-pink-50/30 rounded-2xl py-3 px-4 font-bold text-slate-700 focus:ring-pink-500 focus:border-pink-500 transition placeholder-slate-300">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <label for="password_confirmation" class="block text-[10px] font-black text-slate-700 uppercase tracking-[0.2em] mb-1 ml-1">Konfirmasi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                    placeholder="••••••••"
                    class="w-full border-pink-100 bg-pink-50/30 rounded-2xl py-3 px-4 font-bold text-slate-700 focus:ring-pink-500 focus:border-pink-500 transition placeholder-slate-300">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <div class="pt-4 space-y-4">
            <button type="submit" class="w-full bg-slate-800 text-white font-black py-4 rounded-2xl shadow-lg shadow-slate-200 hover:bg-pink-600 hover:-translate-y-1 transition duration-300 uppercase tracking-widest text-sm">
                Daftar Sekarang 🍩
            </button>

            <div class="text-center">
                <p class="text-sm text-slate-500 font-medium">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-pink-500 font-black hover:underline">
                        Login di sini
                    </a>
                </p>
            </div>
        </div>
    </form>
</x-guest-layout>