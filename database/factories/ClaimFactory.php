<?php

namespace Database\Factories;

use App\Enums\ClaimStatus;
use App\Models\Claim;
use App\Models\ItemReport;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Claim>
 */
class ClaimFactory extends Factory
{
    public function definition(): array
    {
        return [
            'item_report_id' => ItemReport::factory()->found()->published(),
            'claimant_id' => User::factory(),
            'claim_reason' => fake()->paragraph(),
            'ownership_evidence' => fake()->paragraph(),
            'status' => ClaimStatus::Submitted,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ClaimStatus::Approved,
            'reviewed_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ClaimStatus::Rejected,
            'admin_note' => fake()->sentence(),
            'reviewed_at' => now(),
        ]);
    }
}
