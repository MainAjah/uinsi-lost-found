<x-guest-layout>
    <div class="mb-6">
        <span class="eyebrow">{{ __('Area aman') }}</span>
        <h1 class="mt-2 font-display text-2xl tracking-tight text-stone-900">{{ __('Konfirmasi kata sandi') }}</h1>
        <p class="mt-1.5 text-sm leading-relaxed text-stone-600">
            {{ __('Ini adalah area aman aplikasi. Masukkan kata sandi Anda sebelum melanjutkan.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Kata Sandi')" />
            <x-text-input id="password" class="w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full">
                {{ __('Konfirmasi') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
