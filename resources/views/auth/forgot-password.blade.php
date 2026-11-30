<x-guest-layout>
    <div class="mb-6">
        <span class="eyebrow">{{ __('Pemulihan akun') }}</span>
        <h1 class="mt-2 font-display text-2xl tracking-tight text-stone-900">{{ __('Lupa kata sandi?') }}</h1>
        <p class="mt-1.5 text-sm leading-relaxed text-stone-600">
            {{ __('Masukkan alamat email Anda. Kami akan mengirimkan tautan untuk membuat kata sandi baru.') }}
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full">
                {{ __('Kirim Tautan Reset') }}
            </x-primary-button>
        </div>
    </form>

    <p class="mt-6 text-center text-sm text-stone-600">
        <a href="{{ route('login') }}" class="link">{{ __('Kembali ke halaman masuk') }}</a>
    </p>
</x-guest-layout>
