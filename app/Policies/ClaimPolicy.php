<?php

namespace App\Policies;

use App\Enums\ClaimStatus;
use App\Models\Claim;
use App\Models\User;

class ClaimPolicy
{
    /**
     * Detail klaim dan berkas bukti hanya boleh diakses oleh pemohon atau admin.
     */
    public function view(User $user, Claim $claim): bool
    {
        return $claim->claimant_id === $user->id || $user->isAdmin();
    }

    /**
     * D-11: Bukti klaim hanya dapat diubah oleh pemohon saat status `needs_more_info`.
     */
    public function update(User $user, Claim $claim): bool
    {
        return $claim->claimant_id === $user->id
            && $claim->status === ClaimStatus::NeedsMoreInfo;
    }
}
