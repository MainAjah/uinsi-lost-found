@php
    $isEdit = isset($report) && $report !== null;
    $selectedType = old('type', $isEdit ? $report->type->value : ($defaultType->value ?? 'lost'));
    $selectedCategory = old('category_id', $isEdit ? $report->category_id : '');
    $selectedLocation = old('location_id', $isEdit ? $report->location_id : '');
    $incidentDate = old('incident_date', $isEdit ? $report->incident_date->format('Y-m-d') : '');
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-8">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <section class="space-y-5">
        <div class="flex items-center gap-2">
            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-clay-100 text-xs font-semibold text-clay-800">1</span>
            <h3 class="text-sm font-semibold text-stone-900">{{ __('Informasi barang') }}</h3>
        </div>

        <div>
            <x-input-label for="type" :value="__('Jenis Laporan')" />

            @if ($isEdit)
                <p class="mt-2 inline-flex flex-wrap items-center gap-2 text-sm text-stone-700">
                    <span class="badge bg-cream-100 text-stone-700 ring-1 ring-inset ring-stone-200/70">
                        {{ $report->type->label() }}
                    </span>
                    <span class="text-xs text-stone-500">{{ __('Jenis laporan tidak dapat diubah setelah dibuat.') }}</span>
                </p>
            @else
                <select id="type" name="type" class="field" required>
                    @foreach (\App\Enums\ReportType::cases() as $type)
                        <option value="{{ $type->value }}" @selected($selectedType === $type->value)>{{ $type->label() }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('type')" class="mt-2" />
            @endif
        </div>

        <div>
            <x-input-label for="title" :value="__('Nama Barang')" />
            <x-text-input id="title" name="title" type="text" class="w-full" :value="old('title', $isEdit ? $report->title : '')" required autofocus placeholder="{{ __('Contoh: Dompet kulit warna cokelat') }}" />
            <x-input-error :messages="$errors->get('title')" class="mt-2" />
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="brand" :value="__('Merek')" />
                <x-text-input id="brand" name="brand" type="text" class="w-full" :value="old('brand', $isEdit ? $report->brand : '')" placeholder="{{ __('mis. Samsung, Eiger, tidak tahu') }}" />
                <p class="mt-1.5 text-xs text-stone-500">{{ __('Opsional. Isi jika merek barang diketahui.') }}</p>
                <x-input-error :messages="$errors->get('brand')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="color" :value="__('Warna')" />
                <x-text-input id="color" name="color" type="text" class="w-full" :value="old('color', $isEdit ? $report->color : '')" placeholder="{{ __('mis. Hitam, biru tua, tidak tahu') }}" />
                <p class="mt-1.5 text-xs text-stone-500">{{ __('Opsional. Membantu admin mengenali barang.') }}</p>
                <x-input-error :messages="$errors->get('color')" class="mt-2" />
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="category_id" :value="__('Kategori')" />
                <select id="category_id" name="category_id" class="field" required>
                    <option value="">{{ __('— Pilih kategori —') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) $selectedCategory === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="incident_date" :value="__('Tanggal Kejadian')" />
                <x-text-input id="incident_date" name="incident_date" type="date" class="w-full" :value="$incidentDate" max="{{ now()->toDateString() }}" required />
                <x-input-error :messages="$errors->get('incident_date')" class="mt-2" />
            </div>
        </div>
    </section>

    <section class="space-y-5 border-t border-stone-100 pt-7">
        <div class="flex items-center gap-2">
            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-sage-100 text-xs font-semibold text-sage-800">2</span>
            <h3 class="text-sm font-semibold text-stone-900">{{ __('Lokasi & waktu') }}</h3>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="location_id" :value="__('Lokasi')" />
                <select id="location_id" name="location_id" class="field" required>
                    <option value="">{{ __('— Pilih lokasi —') }}</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}" @selected((string) $selectedLocation === (string) $location->id)>{{ $location->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('location_id')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="location_detail" :value="__('Keterangan Lokasi (opsional)')" />
                <x-text-input id="location_detail" name="location_detail" type="text" class="w-full" :value="old('location_detail', $isEdit ? $report->location_detail : '')" placeholder="{{ __('Contoh: lantai 2 dekat lift') }}" />
                <p class="mt-1.5 text-xs text-stone-500">{{ __('Wajib diisi jika memilih lokasi "Lainnya".') }}</p>
                <x-input-error :messages="$errors->get('location_detail')" class="mt-2" />
            </div>
        </div>
    </section>

    <section class="space-y-5 border-t border-stone-100 pt-7">
        <div class="flex items-center gap-2">
            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-amber-100 text-xs font-semibold text-amber-800">3</span>
            <h3 class="text-sm font-semibold text-stone-900">{{ __('Deskripsi & privasi') }}</h3>
        </div>

        <div>
            <x-input-label for="description" :value="__('Deskripsi Publik')" />
            <textarea id="description" name="description" rows="4" class="field" required placeholder="{{ __('Jelaskan bentuk, warna, dan kondisi barang. Jangan tulis nomor telepon atau data pribadi di sini.') }}">{{ old('description', $isEdit ? $report->description : '') }}</textarea>
            <p class="mt-1.5 text-xs text-stone-500">{{ __('Deskripsi ini akan terlihat publik setelah laporan disetujui admin.') }}</p>
            <x-input-error :messages="$errors->get('description')" class="mt-2" />
        </div>

        <div class="rounded-2xl border border-amber-200/80 bg-amber-50/70 p-4 sm:p-5">
            <x-input-label for="private_details" :value="__('Ciri Khusus / Detail Privat (opsional)')" />
            <textarea id="private_details" name="private_details" rows="3" class="field" placeholder="{{ __('Contoh: nomor seri, isi dompet, goresan khusus. Hanya Anda dan admin yang dapat melihat ini.') }}">{{ old('private_details', $isEdit ? $report->private_details : '') }}</textarea>
            <p class="mt-1.5 text-xs text-amber-800">{{ __('Jangan tulis nomor telepon atau email di sini. Detail ini tidak pernah ditampilkan di halaman publik.') }}</p>
            <x-input-error :messages="$errors->get('private_details')" class="mt-2" />
        </div>
    </section>

    <section class="space-y-4 border-t border-stone-100 pt-7">
        <div class="flex items-center gap-2">
            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-cream-100 text-xs font-semibold text-stone-700">4</span>
            <h3 class="text-sm font-semibold text-stone-900">{{ __('Foto barang') }}</h3>
        </div>

        @if ($isEdit && $report->photo_path)
            <div class="flex flex-wrap items-end gap-4">
                <img src="{{ asset('storage/'.$report->photo_path) }}" alt="{{ __('Foto laporan') }}" class="h-32 w-auto rounded-xl border border-stone-200 object-cover">
                <label class="inline-flex items-center gap-2 text-sm text-stone-700">
                    <input type="checkbox" name="remove_photo" value="1" @checked(old('remove_photo')) class="rounded border-stone-300 text-clay-600 shadow-sm focus:ring-clay-300">
                    {{ __('Hapus foto ini saat menyimpan') }}
                </label>
            </div>
        @endif

        <div>
            <input id="photo" name="photo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                   class="block w-full cursor-pointer rounded-xl border border-stone-300 bg-white/80 text-sm text-stone-600 file:me-3 file:rounded-l-xl file:border-0 file:bg-cream-100 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-stone-700 hover:file:bg-cream-200">
            <p class="mt-1.5 text-xs text-stone-500">{{ __('JPG, PNG, atau WebP. Maksimal 2 MB. Metadata EXIF/GPS dihapus otomatis sebelum disimpan.') }}</p>
            <x-input-error :messages="$errors->get('photo')" class="mt-2" />
        </div>
    </section>

    <div class="flex flex-wrap items-center gap-3 border-t border-stone-100 pt-6">
        <x-primary-button>{{ $submitLabel }}</x-primary-button>
        <a href="{{ $cancelUrl }}" class="link text-sm">{{ __('Batal') }}</a>
    </div>
</form>
