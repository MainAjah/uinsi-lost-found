<?php

namespace App\Http\Requests;

/**
 * Jenis laporan (`lost`/`found`) sengaja tidak dapat diubah setelah dibuat.
 * Mengubah jenis laporan di tengah proses moderasi akan membingungkan admin
 * dan dapat dipakai untuk menghindari aturan klaim pada laporan found.
 */
class UpdateItemReportRequest extends ItemReportRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return $this->commonRules();
    }
}
