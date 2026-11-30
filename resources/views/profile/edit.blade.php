<x-app-layout>
    <x-slot name="header">
        <div>
            <span class="eyebrow">{{ __('Pengaturan akun') }}</span>
            <h2 class="mt-1 font-display text-2xl tracking-tight text-stone-900">
                {{ __('Profil') }}
            </h2>
        </div>
    </x-slot>

    <div class="page-shell py-8 sm:py-10">
        <div class="mx-auto max-w-3xl space-y-6">
            <div class="card p-6 sm:p-8">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="card p-6 sm:p-8">
                @include('profile.partials.update-password-form')
            </div>

            <div class="card border-rose-200/70 p-6 sm:p-8">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
