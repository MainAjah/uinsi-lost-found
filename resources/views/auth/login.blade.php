<x-guest-layout>
    <div class="mb-6">
        <span class="eyebrow">{{ __('Masuk') }}</span>
        <h1 class="mt-2 font-display text-2xl tracking-tight text-stone-900">{{ __('Selamat datang kembali') }}</h1>
        <p class="mt-1.5 text-sm text-stone-600">{{ __('Masuk untuk memantau laporan dan klaim Anda.') }}</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Kata Sandi')" />
            <x-text-input id="password" class="w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between gap-3 pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2">
                <input id="remember_me" type="checkbox" class="rounded border-stone-300 text-clay-600 shadow-sm focus:ring-clay-300" name="remember">
                <span class="text-sm text-stone-600">{{ __('Ingat saya') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="link text-sm" href="{{ route('password.request') }}">
                    {{ __('Lupa kata sandi?') }}
                </a>
            @endif
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full">
                {{ __('Masuk') }}
            </x-primary-button>
        </div>
    </form>

    @if (Route::has('register'))
        <p class="mt-6 text-center text-sm text-stone-600">
            {{ __('Belum punya akun?') }}
            <a href="{{ route('register') }}" class="link">{{ __('Daftar sekarang') }}</a>
        </p>
    @endif
</x-guest-layout>
