<x-public-layout>
    <div class="page-shell space-y-8 py-10 sm:py-14">
        <header class="max-w-2xl">
            <span class="eyebrow">{{ __('Papan temuan') }}</span>
            <h1 class="mt-2 font-display text-3xl tracking-tight text-stone-900 sm:text-4xl">{{ __('Daftar Laporan Publik') }}</h1>
            <p class="mt-3 text-sm leading-relaxed text-stone-600">
                {{ __('Cari dan filter laporan barang hilang maupun barang ditemukan yang telah dipublikasikan.') }}
            </p>
        </header>

        <form method="GET" action="{{ route('public.reports.index') }}" class="card p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2 text-sm font-semibold text-stone-900">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-clay-100 text-clay-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z" />
                        </svg>
                    </span>
                    {{ __('Saring laporan') }}
                </div>
                <a href="{{ route('public.reports.index') }}" class="text-xs font-semibold text-stone-500 transition hover:text-clay-700">
                    {{ __('Reset filter') }}
                </a>
            </div>

            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <x-input-label for="q" :value="__('Kata Kunci')" />
                    <x-text-input id="q" name="q" type="text" class="w-full"
                                  :value="$filters['q'] ?? ''"
                                  placeholder="{{ __('Nama barang, deskripsi, atau lokasi') }}" />
                    <x-input-error :messages="$errors->get('q')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="type" :value="__('Jenis Laporan')" />
                    <select id="type" name="type" class="field">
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
                    <select id="category_id" name="category_id" class="field">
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
                    <select id="location_id" name="location_id" class="field">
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
                    <x-text-input id="date_from" name="date_from" type="date" class="w-full"
                                  :value="$filters['date_from'] ?? ''" />
                    <x-input-error :messages="$errors->get('date_from')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="date_to" :value="__('Sampai Tanggal')" />
                    <x-text-input id="date_to" name="date_to" type="date" class="w-full"
                                  :value="$filters['date_to'] ?? ''" />
                    <x-input-error :messages="$errors->get('date_to')" class="mt-1" />
                </div>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-3 border-t border-stone-100 pt-5">
                <x-primary-button>{{ __('Terapkan Filter') }}</x-primary-button>
                <a href="{{ route('public.reports.index') }}" class="link text-sm">
                    {{ __('Tampilkan semua') }}
                </a>
            </div>
        </form>

        @if ($reports->isEmpty())
            <div class="card p-12 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-cream-100 text-clay-400">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z" />
                    </svg>
                </span>
                <h3 class="mt-4 font-display text-lg font-semibold text-stone-900">{{ __('Tidak ada laporan yang cocok') }}</h3>
                <p class="mx-auto mt-2 max-w-sm text-sm text-stone-600">
                    {{ __('Coba ubah kata kunci atau reset filter pencarian Anda.') }}
                </p>
                <div class="mt-6">
                    <a href="{{ route('public.reports.index') }}" class="btn btn-secondary">
                        {{ __('Lihat Semua Laporan') }}
                    </a>
                </div>
            </div>
        @else
            <div class="flex flex-wrap items-center justify-between gap-2 text-sm text-stone-600">
                <p>
                    {{ __('Menampilkan :dari–:sampai dari :total laporan', [
                        'dari' => $reports->firstItem(),
                        'sampai' => $reports->lastItem(),
                        'total' => $reports->total(),
                    ]) }}
                </p>
                @if (($filters['q'] ?? null) || ($filters['type'] ?? null) || ($filters['category_id'] ?? null) || ($filters['location_id'] ?? null))
                    <span class="badge bg-clay-50 text-clay-800 ring-1 ring-inset ring-clay-200/70">{{ __('Filter aktif') }}</span>
                @endif
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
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
