<?php

namespace App\Models;

use App\Enums\ReportStatus;
use App\Enums\ReportType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
    'brand',
    'color',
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

    /**
     * Barang temuan yang sudah dipublikasikan tetapi belum diambil
     * selama lebih dari jumlah bulan yang ditentukan.
     *
     * @param  Builder<ItemReport>  $query
     */
    public function scopeOverdue(Builder $query, int $months = 4): void
    {
        $query->where('type', ReportType::Found->value)
            ->where('status', ReportStatus::Published->value)
            ->where('incident_date', '<=', now()->subMonths($months)->toDateString());
    }

    /**
     * Apakah barang temuan ini sudah lewat batas waktu pengambilan.
     */
    public function isOverdue(int $months = 4): bool
    {
        return $this->type === ReportType::Found
            && $this->status === ReportStatus::Published
            && $this->incident_date->lte(now()->subMonths($months));
    }

    public function isOwnedBy(?User $user): bool
    {
        return $user !== null && $this->user_id === $user->id;
    }
}
