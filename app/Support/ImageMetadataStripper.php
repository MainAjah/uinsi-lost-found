<?php

namespace App\Support;

use InvalidArgumentException;
use RuntimeException;

/**
 * Menghapus metadata gambar (EXIF, GPS, XMP, komentar) tanpa membutuhkan
 * ekstensi GD/Imagick.
 *
 * Keputusan D-04 mewajibkan EXIF dihapus karena foto ponsel dapat memuat
 * koordinat GPS dan waktu pengambilan. Lingkungan proyek tidak memiliki GD,
 * sehingga pembersihan dilakukan langsung pada struktur berkas:
 *
 * - JPEG: seluruh segmen APP1..APP15 dan COM dibuang (EXIF/XMP ada di APP1).
 * - PNG : chunk eXIf, tEXt, zTXt, iTXt, dan tIME dibuang.
 * - WebP: chunk EXIF dan XMP dibuang, flag EXIF/XMP pada VP8X dibersihkan.
 *
 * Berkas yang strukturnya tidak dikenali DITOLAK, bukan disimpan apa adanya,
 * agar metadata privat tidak lolos karena parser gagal.
 */
final class ImageMetadataStripper
{
    public function strip(string $contents, string $extension): string
    {
        return match (strtolower($extension)) {
            'jpg', 'jpeg' => $this->stripJpeg($contents),
            'png' => $this->stripPng($contents),
            'webp' => $this->stripWebp($contents),
            default => throw new InvalidArgumentException("Format gambar tidak didukung: {$extension}"),
        };
    }

    private function stripJpeg(string $data): string
    {
        if (strlen($data) < 4 || substr($data, 0, 2) !== "\xFF\xD8") {
            throw new RuntimeException('Struktur JPEG tidak valid.');
        }

        $length = strlen($data);
        $output = "\xFF\xD8";
        $offset = 2;

        while ($offset < $length) {
            if ($data[$offset] !== "\xFF") {
                throw new RuntimeException('Struktur JPEG tidak valid.');
            }

            // Lewati byte pengisi 0xFF sebelum penanda.
            while ($offset < $length && $data[$offset] === "\xFF") {
                $offset++;
            }

            if ($offset >= $length) {
                throw new RuntimeException('Struktur JPEG terpotong.');
            }

            $marker = ord($data[$offset]);
            $offset++;

            // EOI — akhir gambar.
            if ($marker === 0xD9) {
                return $output."\xFF\xD9";
            }

            // SOS — mulai data terkompresi; sisanya disalin apa adanya.
            if ($marker === 0xDA) {
                return $output."\xFF\xDA".substr($data, $offset);
            }

            // Penanda tanpa panjang segmen.
            if ($marker === 0x01 || ($marker >= 0xD0 && $marker <= 0xD7)) {
                $output .= "\xFF".chr($marker);

                continue;
            }

            if ($offset + 2 > $length) {
                throw new RuntimeException('Struktur JPEG terpotong.');
            }

            $segmentLength = unpack('n', substr($data, $offset, 2))[1];

            if ($segmentLength < 2 || $offset + $segmentLength > $length) {
                throw new RuntimeException('Panjang segmen JPEG tidak valid.');
            }

            $segment = substr($data, $offset, $segmentLength);
            $offset += $segmentLength;

            // APP1..APP15 (EXIF/XMP/ICC/Photoshop) dan COM dibuang.
            // APP0 (JFIF) dipertahankan agar kompatibilitas decoder aman.
            if (($marker >= 0xE1 && $marker <= 0xEF) || $marker === 0xFE) {
                continue;
            }

            $output .= "\xFF".chr($marker).$segment;
        }

        throw new RuntimeException('Struktur JPEG tidak valid.');
    }

    private function stripPng(string $data): string
    {
        $signature = "\x89PNG\r\n\x1A\n";

        if (strlen($data) < 8 || substr($data, 0, 8) !== $signature) {
            throw new RuntimeException('Struktur PNG tidak valid.');
        }

        $length = strlen($data);
        $output = $signature;
        $offset = 8;
        $removedChunks = ['eXIf', 'tEXt', 'zTXt', 'iTXt', 'tIME'];

        while ($offset + 12 <= $length) {
            $chunkLength = unpack('N', substr($data, $offset, 4))[1];
            $chunkType = substr($data, $offset + 4, 4);
            $chunkTotal = 12 + $chunkLength;

            if ($offset + $chunkTotal > $length) {
                throw new RuntimeException('Struktur PNG terpotong.');
            }

            $chunk = substr($data, $offset, $chunkTotal);
            $offset += $chunkTotal;

            if (! in_array($chunkType, $removedChunks, true)) {
                $output .= $chunk;
            }

            if ($chunkType === 'IEND') {
                return $output;
            }
        }

        throw new RuntimeException('Struktur PNG tidak memiliki IEND.');
    }

    private function stripWebp(string $data): string
    {
        if (strlen($data) < 12 || substr($data, 0, 4) !== 'RIFF' || substr($data, 8, 4) !== 'WEBP') {
            throw new RuntimeException('Struktur WebP tidak valid.');
        }

        $length = strlen($data);
        $offset = 12;
        $chunks = '';

        while ($offset + 8 <= $length) {
            $fourCc = substr($data, $offset, 4);
            $chunkSize = unpack('V', substr($data, $offset + 4, 4))[1];
            $padding = $chunkSize % 2;
            $nextOffset = $offset + 8 + $chunkSize + $padding;

            if ($nextOffset > $length) {
                throw new RuntimeException('Struktur WebP terpotong.');
            }

            $chunkData = substr($data, $offset + 8, $chunkSize);
            $offset = $nextOffset;

            if ($fourCc === 'EXIF' || $fourCc === 'XMP ') {
                continue;
            }

            if ($fourCc === 'VP8X' && $chunkData !== '') {
                // Bit 0x08 = EXIF, 0x04 = XMP.
                $chunkData = chr(ord($chunkData[0]) & ~0x0C).substr($chunkData, 1);
            }

            $chunks .= $fourCc.pack('V', $chunkSize).$chunkData.($padding ? "\0" : '');
        }

        return 'RIFF'.pack('V', 4 + strlen($chunks)).'WEBP'.$chunks;
    }
}
