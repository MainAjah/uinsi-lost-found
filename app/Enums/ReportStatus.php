<?php

namespace App\Enums;

enum ReportStatus: string
{
    case PendingReview = 'pending_review';
    case Published = 'published';
    case Rejected = 'rejected';
    case Returned = 'returned';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::PendingReview => 'Menunggu Review',
            self::Published => 'Dipublikasikan',
            self::Rejected => 'Ditolak',
            self::Returned => 'Sudah Dikembalikan',
            self::Closed => 'Ditutup',
        };
    }

    /**
     * Status yang boleh muncul di daftar dan halaman publik.
     *
     * `closed` sengaja tidak termasuk: laporan ditutup tetap dapat dilihat
     * pemilik dan admin, tetapi tidak lagi ditampilkan sebagai laporan aktif.
     *
     * @return array<int, self>
     */
    public static function publiclyVisible(): array
    {
        return [self::Published, self::Returned];
    }

    /**
     * Status yang masih dapat menerima klaim baru.
     */
    public function acceptsClaims(): bool
    {
        return $this === self::Published;
    }
}
