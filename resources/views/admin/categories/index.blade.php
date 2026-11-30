<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <span class="eyebrow">{{ __('Area admin') }}</span>
                <h2 class="mt-1 font-display text-2xl tracking-tight text-stone-900">
                    {{ __('Kelola Kategori') }}
                </h2>
                <p class="mt-1.5 text-sm text-stone-600">
                    {{ __('Kategori nonaktif tidak muncul pada form laporan baru.') }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">
                    {{ __('Tambah Kategori') }}
                </a>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm">
                    {{ __('Dashboard Admin') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="page-shell py-8 sm:py-10">
        <div class="mx-auto max-w-5xl space-y-6">
            @php
                $messages = [
                    'category-created' => __('Kategori berhasil ditambahkan.'),
                    'category-updated' => __('Kategori berhasil diperbarui.'),
                    'category-deleted' => __('Kategori berhasil dihapus.'),
                ];
            @endphp

            @if (session('status') && isset($messages[session('status')]))
                <div class="notice notice-success">
                    {{ $messages[session('status')] }}
                </div>
            @endif

            @if ($errors->has('category'))
                <div class="notice notice-danger">
                    {{ $errors->first('category') }}
                </div>
            @endif

            <div class="card overflow-hidden">
                <ul class="divide-y divide-stone-100">
                    @forelse ($categories as $category)
                        <li class="flex flex-wrap items-center justify-between gap-4 p-5 transition hover:bg-cream-50/60 sm:p-6">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-sm font-semibold text-stone-900">{{ $category->name }}</span>
                                    <span class="badge {{ $category->is_active ? 'bg-sage-100 text-sage-800 ring-1 ring-inset ring-sage-200/70' : 'bg-cream-100 text-stone-600 ring-1 ring-inset ring-stone-200/70' }}">
                                        {{ $category->is_active ? __('Aktif') : __('Nonaktif') }}
                                    </span>
                                </div>
                                @if ($category->description)
                                    <p class="mt-1 text-sm text-stone-600">{{ $category->description }}</p>
                                @endif
                                <p class="mt-1 text-xs text-stone-400">
                                    {{ __(':jumlah laporan terkait', ['jumlah' => $category->item_reports_count]) }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-secondary btn-sm">
                                    {{ __('Ubah') }}
                                </a>

                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                      onsubmit="return confirm('{{ __('Hapus kategori ini?') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        {{ __('Hapus') }}
                                    </button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <li class="p-12 text-center">
                            <h3 class="font-display text-lg font-semibold text-stone-900">{{ __('Belum ada kategori') }}</h3>
                            <p class="mt-2 text-sm text-stone-600">{{ __('Tambahkan kategori pertama untuk mulai mengelompokkan laporan.') }}</p>
                        </li>
                    @endforelse
                </ul>
            </div>

            @if ($categories->hasPages())
                <div>{{ $categories->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
