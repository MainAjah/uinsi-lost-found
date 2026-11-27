<?php

namespace App\Policies;

use App\Enums\ReportStatus;
use App\Models\ItemReport;
use App\Models\User;

class ItemReportPolicy
{
    /**
     * Detail laporan bersifat privat: hanya pemilik dan admin.
     */
    public function view(User $user, ItemReport $report): bool
    {
        return $report->isOwnedBy($user) || $user->isAdmin();
    }

    /**
     * Pengguna hanya boleh mengubah laporannya sendiri dan hanya selama
     * masih menunggu review. Laporan yang sudah dipublikasikan tidak boleh
     * diubah agar tidak melewati moderasi admin.
     */
    public function update(User $user, ItemReport $report): bool
    {
        return $report->isOwnedBy($user)
            && $report->status === ReportStatus::PendingReview;
    }

    /**
     * Hapus oleh pemilik memakai soft delete (D-12) dan hanya untuk laporan
     * yang belum dipublikasikan.
     */
    public function delete(User $user, ItemReport $report): bool
    {
        return $report->isOwnedBy($user)
            && $report->status === ReportStatus::PendingReview;
    }
}
