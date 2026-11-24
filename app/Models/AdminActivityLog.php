<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Catatan aktivitas admin. Tidak memiliki `updated_at` karena log
 * tidak boleh diubah setelah dibuat.
 */
#[Fillable(['actor_id', 'action', 'entity_type', 'entity_id', 'meta'])]
class AdminActivityLog extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'meta' => 'array',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    /**
     * Helper pencatatan agar format log konsisten di seluruh aplikasi.
     *
     * @param  array<string, mixed>|null  $meta
     */
    public static function record(
        User $actor,
        string $action,
        Model $entity,
        ?array $meta = null,
    ): self {
        return self::create([
            'actor_id' => $actor->id,
            'action' => $action,
            'entity_type' => $entity->getMorphClass(),
            'entity_id' => $entity->getKey(),
            'meta' => $meta,
        ]);
    }
}
