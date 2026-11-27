<x-public-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('Daftar Laporan Publik') }}</h1>
            <p class="mt-1 text-sm text-gray-600">
                {{ __('Cari dan filter laporan barang hilang maupun barang ditemukan yang telah dipublikasikan.') }}
            </p>
        </div>

        <form method="GET" action="{{ route('public.reports.index') }}" class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm space-y-4">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <x-input-label for="q" :value="__('Kata Kunci')" />
                    <x-text-input id="q" name="q" type="text" class="mt-1 block w-full text-sm"
                                  :value="$filters['q'] ?? ''"
                                  placeholder="{{ __('Nama barang, deskripsi, atau detail lokasi') }}" />
                    <x-input-error :messages="$errors->get('q')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="type" :value="__('Jenis Laporan')" />
                    <select id="type" name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="">{{ __('Semua Jenis') }}</option>
                        @foreach (\App\Enums\ReportType::cases() as $type)
                            <option value="{{ $type->value }}" @selected(($filters['type'] ?? '') === $type->value)>
                                {{ $type->label() }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('type')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="category_id" :value="__('Kategori')" />
                    <select id="category_id" name="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="">{{ __('Semua Kategori') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="location_id" :value="__('Lokasi')" />
                    <select id="location_id" name="location_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="">{{ __('Semua Lokasi') }}</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}" @selected((string) ($filters['location_id'] ?? '') === (string) $location->id)>
                                {{ $location->name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('location_id')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="date_from" :value="__('Dari Tanggal')" />
                    <x-text-input id="date_from" name="date_from" type="date" class="mt-1 block w-full text-sm"
                                  :value="$filters['date_from'] ?? ''" />
                    <x-input-error :messages="$errors->get('date_from')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="date_to" :value="__('Sampai Tanggal')" />
                    <x-text-input id="date_to" name="date_to" type="date" class="mt-1 block w-full text-sm"
                                  :value="$filters['date_to'] ?? ''" />
                    <x-input-error :messages="$errors->get('date_to')" class="mt-1" />
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-2">
                <x-primary-button>{{ __('Terapkan Filter') }}</x-primary-button>
                <a href="{{ route('public.reports.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900">
                    {{ __('Reset') }}
                </a>
            </div>
        </form>

        @if ($reports->isEmpty())
            <div class="rounded-lg border border-gray-200 bg-white p-10 text-center">
                <h3 class="text-base font-medium text-gray-900">{{ __('Tidak ada laporan yang cocok') }}</h3>
                <p class="mt-2 text-sm text-gray-500">
                    {{ __('Coba ubah kata kunci atau reset filter pencarian Anda.') }}
                </p>
                <div class="mt-5">
                    <a href="{{ route('public.reports.index') }}"
                       class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 hover:bg-gray-50">
                        {{ __('Lihat Semua Laporan') }}
                    </a>
                </div>
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($reports as $report)
                    <x-public-report-card :report="$report" />
                @endforeach
            </div>

            @if ($reports->hasPages())
                <div>
                    {{ $reports->links() }}
                </div>
            @endif
        @endif
    </div>
</x-public-layout>
