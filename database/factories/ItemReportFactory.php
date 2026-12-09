<?php

namespace Database\Factories;

use App\Enums\ReportStatus;
use App\Enums\ReportType;
use App\Models\Category;
use App\Models\ItemReport;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ItemReport>
 */
class ItemReportFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'location_id' => Location::factory(),
            'type' => ReportType::Lost,
            'title' => fake()->words(3, true),
            'brand' => fake()->optional()->randomElement(['Samsung', 'Eiger', 'Lenovo', 'Honda', 'Faber-Castell']),
            'color' => fake()->optional()->randomElement(['Hitam', 'Putih', 'Biru', 'Merah', 'Cokelat', 'Abu-abu', 'Hijau']),
            'description' => fake()->paragraph(),
            'private_details' => fake()->sentence(),
            'location_detail' => fake()->optional()->sentence(3),
            'incident_date' => fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'status' => ReportStatus::PendingReview,
        ];
    }

    public function lost(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => ReportType::Lost,
        ]);
    }

    public function found(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => ReportType::Found,
        ]);
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ReportStatus::Published,
            'reviewed_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ReportStatus::Rejected,
            'rejection_reason' => fake()->sentence(),
            'reviewed_at' => now(),
        ]);
    }

    public function returned(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ReportStatus::Returned,
            'reviewed_at' => now(),
        ]);
    }
}
