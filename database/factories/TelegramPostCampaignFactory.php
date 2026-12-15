<?php

namespace Database\Factories;

use App\Models\TelegramPostCampaign;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TelegramPostCampaign>
 */
class TelegramPostCampaignFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'status' => 'draft',
            'interval_minutes' => 60,
            'starts_at' => now()->addHour(),
        ];
    }
}
