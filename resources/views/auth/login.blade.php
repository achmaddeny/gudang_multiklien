<x-guest-layout>

    <!-- HAPUS LOGO — KOSONGKAN BAGIAN ATAS -->
    <div class="w-full flex justify-center mb-4 mt-2"></div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-gray-200" />

            <x-text-input id="email"
                class="block mt-1 w-full 
                       bg-white/5 backdrop-blur-md 
                       border border-white/20 
                       text-white placeholder-gray-300
                       focus:border-white/40 focus:ring-white/30
                       rounded-xl shadow-[inset_0_0_10px_rgba(255,255,255,0.15)]"
                type="email"
                name="email"
                :value="old('email')"
                required autofocus autocomplete="username"
                placeholder="name@example.com"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-300" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="text-gray-200" />

            <x-text-input id="password"
                class="block mt-1 w-full 
                       bg-white/5 backdrop-blur-md 
                       border border-white/20
                       text-white placeholder-gray-300
                       focus:border-white/40 focus:ring-white/30
                       rounded-xl shadow-[inset_0_0_10px_rgba(255,255,255,0.15)]"
                type="password"
                name="password"
                required autocomplete="current-password"
                placeholder="••••••••"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300" />
        </div>

        <!-- Remember Me + Forgot Password -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox"
                    class="rounded bg-gray-800/40 border-gray-500 text-blue-400 focus:ring-blue-400">
                <span class="ms-2 text-sm text-gray-300">
                    Remember me
                </span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-blue-300 hover:text-blue-400 transition"
                   href="{{ route('password.request') }}">
                    Forgot your password?
                </a>
            @endif
        </div>

        <!-- Log in Button -->
        <div>
            <button
                class="w-full py-2 px-4 
                       bg-white/20 hover:bg-white/30 
                       text-white rounded-xl font-semibold 
                       shadow-lg backdrop-blur 
                       transition transform hover:-translate-y-0.5">
                Log in
            </button>
        </div>

        <!-- Register Link -->
        <div class="text-center pt-2">
            <p class="text-gray-300">
                Belum punya akun?
                <a href="{{ route('register') }}"
                   class="text-blue-300 hover:text-blue-400 font-semibold transition">
                    Daftar sekarang
                </a>
            </p>
        </div>
    </form>

</x-guest-layout>
