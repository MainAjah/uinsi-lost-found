<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Menyimpan foto laporan sesuai D-04:
 * - hanya jpg/jpeg/png/webp,
 * - nama berkas acak (UUID), ekstensi ditentukan dari MIME asli,
 * - metadata/EXIF dihapus sebelum ditulis,
 * - disimpan di disk `public` pada folder `reports/`.
 */
final class ReportPhotoService
{
    public function __construct(
        private readonly ImageMetadataStripper $stripper,
    ) {}

    public function store(UploadedFile $file): string
    {
        $extension = match ($file->getMimeType()) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => throw ValidationException::withMessages([
                'photo' => __('Format foto harus JPG, PNG, atau WebP.'),
            ]),
        };

        try {
            $contents = $this->stripper->strip($file->get(), $extension);
        } catch (Throwable $exception) {
            report($exception);

            throw ValidationException::withMessages([
                'photo' => __('Foto tidak dapat diproses. Silakan pilih berkas gambar lain.'),
            ]);
        }

        $path = 'reports/'.Str::uuid()->toString().'.'.$extension;

        if (! Storage::disk('public')->put($path, $contents)) {
            throw ValidationException::withMessages([
                'photo' => __('Foto gagal disimpan. Silakan coba lagi.'),
            ]);
        }

        return $path;
    }

    /**
     * Hapus foto lama. Hanya berkas di dalam folder `reports/` yang disentuh
     * agar path aneh dari data lama tidak menghapus berkas lain.
     */
    public function delete(?string $path): void
    {
        if ($path === null || ! Str::startsWith($path, 'reports/')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
