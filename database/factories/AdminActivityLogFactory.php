<?php

namespace Database\Factories;

use App\Models\AdminActivityLog;
use App\Models\ItemReport;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AdminActivityLog>
 */
class AdminActivityLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'actor_id' => User::factory(),
            'action' => 'report.approved',
            'entity_type' => (new ItemReport)->getMorphClass(),
            'entity_id' => fake()->numberBetween(1, 1000),
            'meta' => ['keterangan' => fake()->sentence()],
        ];
    }
}
