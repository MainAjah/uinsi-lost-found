<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Kelola Kategori') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ __('Kategori nonaktif tidak muncul pada form laporan baru.') }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.categories.create') }}"
                   class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-indigo-700">
                    {{ __('Tambah Kategori') }}
                </a>
                <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-600 underline hover:text-gray-900">
                    {{ __('Dashboard Admin') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @php
                $messages = [
                    'category-created' => __('Kategori berhasil ditambahkan.'),
                    'category-updated' => __('Kategori berhasil diperbarui.'),
                    'category-deleted' => __('Kategori berhasil dihapus.'),
                ];
            @endphp

            @if (session('status') && isset($messages[session('status')]))
                <div class="rounded-md border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    {{ $messages[session('status')] }}
                </div>
            @endif

            @if ($errors->has('category'))
                <div class="rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    {{ $errors->first('category') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <ul class="divide-y divide-gray-100">
                    @forelse ($categories as $category)
                        <li class="p-6 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-base font-semibold text-gray-900">{{ $category->name }}</span>
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $category->is_active ? __('Aktif') : __('Nonaktif') }}
                                    </span>
                                </div>
                                @if ($category->description)
                                    <p class="mt-1 text-sm text-gray-500">{{ $category->description }}</p>
                                @endif
                                <p class="mt-1 text-xs text-gray-400">
                                    {{ __(':jumlah laporan terkait', ['jumlah' => $category->item_reports_count]) }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                    {{ __('Ubah') }}
                                </a>

                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                      onsubmit="return confirm('{{ __('Hapus kategori ini?') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center rounded-md border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">
                                        {{ __('Hapus') }}
                                    </button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <li class="p-10 text-center text-sm text-gray-500">{{ __('Belum ada kategori.') }}</li>
                    @endforelse
                </ul>
            </div>

            @if ($categories->hasPages())
                <div>{{ $categories->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
