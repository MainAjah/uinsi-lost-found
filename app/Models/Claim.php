<?php

namespace App\Models;

use App\Enums\ClaimStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Bukti kepemilikan (`ownership_evidence`, `evidence_file_path`) dan
 * `admin_note` disembunyikan dari serialisasi. Hanya pemohon dan admin
 * yang boleh melihatnya, dan itu harus dijaga di controller/policy.
 *
 * `claimant_id` sengaja tidak fillable: pengaju selalu diambil dari
 * pengguna yang sedang login, bukan dari input form.
 * `status` juga tidak fillable agar tidak bisa diubah lewat form.
 */
#[Fillable(['item_report_id', 'claim_reason', 'ownership_evidence', 'evidence_file_path'])]
#[Hidden(['ownership_evidence', 'admin_note', 'evidence_file_path'])]
class Claim extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => ClaimStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<ItemReport, $this>
     */
    public function itemReport(): BelongsTo
    {
        return $this->belongsTo(ItemReport::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function claimant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'claimant_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
