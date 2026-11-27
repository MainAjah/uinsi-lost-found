<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Menyimpan berkas bukti kepemilikan klaim di disk privat (`local`)
 * sesuai keputusan D-06 agar tidak pernah terekspos lewat `storage:link`.
 */
final class ClaimEvidenceService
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
            'application/pdf' => 'pdf',
            default => throw ValidationException::withMessages([
                'evidence_file' => __('Format berkas bukti harus JPG, PNG, WebP, atau PDF.'),
            ]),
        };

        $rawContents = $file->get();

        if ($extension === 'pdf') {
            if (! str_starts_with($rawContents, '%PDF-')) {
                throw ValidationException::withMessages([
                    'evidence_file' => __('Berkas PDF tidak valid.'),
                ]);
            }
            $contents = $rawContents;
        } else {
            try {
                $contents = $this->stripper->strip($rawContents, $extension);
            } catch (Throwable $exception) {
                report($exception);

                throw ValidationException::withMessages([
                    'evidence_file' => __('Gambar bukti tidak dapat diproses. Silakan pilih berkas lain.'),
                ]);
            }
        }

        $path = 'claim-evidence/'.Str::uuid()->toString().'.'.$extension;

        if (! Storage::disk('local')->put($path, $contents)) {
            throw ValidationException::withMessages([
                'evidence_file' => __('Berkas bukti gagal disimpan. Silakan coba lagi.'),
            ]);
        }

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path === null || ! Str::startsWith($path, 'claim-evidence/')) {
            return;
        }

        Storage::disk('local')->delete($path);
    }
}
