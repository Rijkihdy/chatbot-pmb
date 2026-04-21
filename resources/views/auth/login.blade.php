<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Username -->
        <div class="mt-4">
            <x-input-label for="username" :value="__('Username')" class="text-gray-700 dark:text-gray-200" />
            <input 
              id="username" 
              type="text" 
              name="username" 
              value="{{ old('username') }}" 
              required autofocus
              class="w-full px-4 py-2 mt-1 border border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition"
              placeholder="Masukkan username Anda"
            />
            <x-input-error :messages="$errors->get('username')" class="mt-2 text-sm text-red-600 dark:text-red-400" />
        </div>

        <!-- Password -->
        <div class="mt-6">
            <x-input-label for="password" :value="__('Kata Sandi')" class="text-gray-700 dark:text-gray-200" />
            <input 
              id="password" 
              type="password" 
              name="password" 
              required autocomplete="current-password"
              class="w-full px-4 py-2 mt-1 border border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition"
              placeholder="Masukkan Kata Sandi Anda"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600 dark:text-red-400" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center mt-6">
            <input 
              id="remember_me" 
              type="checkbox" 
              name="remember" 
              class="h-4 w-4 text-blue-600 rounded border-gray-300 dark:border-gray-600 focus:ring-blue-600"
            />
            <label for="remember_me" class="ml-2 text-sm text-gray-600 dark:text-gray-400">
                {{ __('Ingatkan saya') }}
            </label>
        </div>

        <!-- Forgot Password & Button -->
        <div class="flex items-center justify-between mt-8">
            @if (Route::has('password.request'))
                <a 
                  href="{{ route('password.request') }}" 
                  class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-200 underline transition"
                >
                    {{ __('Lupa kata sandi?') }}
                </a>
            @endif

            <button 
              type="submit" 
              class="px-10 py-2 bg-yellow-400 text-blue-800 font-semibold rounded-lg shadow-md hover:bg-yellow-300 transition-all duration-200"
            >
                {{ __('Login') }}
            </button>
        </div>

        <!-- Link Daftar -->
        <div class="mt-6 text-center">
            <span class="text-gray-600 dark:text-gray-400 text-sm">Belum punya akun?</span>
            <a href="{{ route('register') }}" class="text-blue-600 dark:text-blue-400 font-medium hover:underline ml-1">
                Daftar di sini
            </a>
        </div>
    </form>
</x-guest-layout>
