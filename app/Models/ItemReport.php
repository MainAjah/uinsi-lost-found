<?php

namespace App\Models;

use App\Enums\ClaimStatus;
use App\Enums\ReportStatus;
use App\Enums\ReportType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * `status`, `rejection_reason`, `reviewed_by`, `reviewed_at`, dan `user_id`
 * sengaja TIDAK fillable. Status hanya boleh berubah lewat aksi admin,
 * bukan lewat mass assignment dari form.
 *
 * `private_details` dan `rejection_reason` disembunyikan dari serialisasi
 * agar tidak ikut terkirim ke JSON/API secara tidak sengaja.
 */
#[Fillable([
    'type',
    'title',
    'description',
    'private_details',
    'category_id',
    'location_id',
    'location_detail',
    'incident_date',
    'photo_path',
])]
#[Hidden(['private_details', 'rejection_reason'])]
class ItemReport extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'type' => ReportType::class,
            'status' => ReportStatus::class,
            'incident_date' => 'date',
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo<Location, $this>
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * @return HasMany<Claim, $this>
     */
    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }

    /**
     * Hanya laporan yang boleh tampil di halaman publik.
     *
     * @param  Builder<ItemReport>  $query
     */
    public function scopePubliclyVisible(Builder $query): void
    {
        $query->whereIn('status', array_map(
            fn (ReportStatus $status) => $status->value,
            ReportStatus::publiclyVisible(),
        ));
    }

    public function isOwnedBy(?User $user): bool
    {
        return $user !== null && $this->user_id === $user->id;
    }

    /**
     * Laporan dapat diklaim jika berjenis `found`, berstatus `published`,
     * belum memiliki klaim yang disetujui, bukan milik pengguna yang sama,
     * dan pengguna belum pernah mengajukan klaim pada laporan ini.
     */
    public function isClaimableBy(?User $user): bool
    {
        if ($this->type !== ReportType::Found || ! $this->status->acceptsClaims()) {
            return false;
        }

        if ($this->claims()->where('status', ClaimStatus::Approved->value)->exists()) {
            return false;
        }

        if ($user === null) {
            return true;
        }

        if ($this->isOwnedBy($user)) {
            return false;
        }

        return ! $this->claims()->where('claimant_id', $user->id)->exists();
    }
}
