<?php

namespace Database\Factories;

use App\Models\TelegramPostTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TelegramPostTemplate>
 */
class TelegramPostTemplateFactory extends Factory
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
            'body' => fake()->paragraph(),
            'status' => 'draft',
        ];
    }
}
