<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <span class="eyebrow">{{ __('Kategori') }}</span>
                <h2 class="mt-1 font-display text-2xl tracking-tight text-stone-900">{{ __('Ubah Kategori') }}</h2>
            </div>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary btn-sm">{{ __('Kembali') }}</a>
        </div>
    </x-slot>

    <div class="page-shell py-8 sm:py-10">
        <div class="mx-auto max-w-2xl">
            <div class="card p-6 sm:p-8">
                <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="name" :value="__('Nama Kategori')" />
                        <x-text-input id="name" name="name" type="text" class="w-full" :value="old('name', $category->name)" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" :value="__('Deskripsi (opsional)')" />
                        <textarea id="description" name="description" rows="3" class="field">{{ old('description', $category->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <label class="inline-flex items-center gap-2.5 text-sm text-stone-700">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active))
                               class="rounded border-stone-300 text-clay-600 shadow-sm focus:ring-clay-300">
                        {{ __('Kategori aktif (tampil pada form laporan)') }}
                    </label>

                    <div class="flex items-center gap-3 border-t border-stone-100 pt-5">
                        <x-primary-button>{{ __('Simpan Perubahan') }}</x-primary-button>
                        <a href="{{ route('admin.categories.index') }}" class="link text-sm">{{ __('Batal') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
