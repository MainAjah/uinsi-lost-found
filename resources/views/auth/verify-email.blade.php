<x-guest-layout>
    <div class="mb-6">
        <span class="eyebrow">{{ __('Verifikasi email') }}</span>
        <h1 class="mt-2 font-display text-2xl tracking-tight text-stone-900">{{ __('Satu langkah lagi') }}</h1>
        <p class="mt-1.5 text-sm leading-relaxed text-stone-600">
            {{ __('Terima kasih sudah mendaftar! Sebelum memulai, verifikasi alamat email Anda melalui tautan yang baru kami kirimkan.') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="notice notice-success mb-4">
            {{ __('Tautan verifikasi baru telah dikirim ke alamat email yang Anda daftarkan.') }}
        </div>
    @endif

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button>
                {{ __('Kirim Ulang Email Verifikasi') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="link text-sm">
                {{ __('Keluar') }}
            </button>
        </form>
    </div>
</x-guest-layout>
