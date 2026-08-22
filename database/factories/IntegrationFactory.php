<?php

namespace Database\Factories;

use App\Enums\IntegrationStatus;
use App\Models\Integration;
use App\Models\Organisation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Integration>
 */
class IntegrationFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'organisation_id' => Organisation::factory(),
            'category' => fake()->randomElement(['Communication Channels', 'Payment & Scoring', 'Credit Bureaus']),
            'name' => fake()->unique()->company(),
            'icon' => 'images/integrations/placeholder.svg',
            'description' => fake()->sentence(),
            'config' => [
                'api_key' => fake()->uuid(),
                'sandbox' => fake()->boolean(),
            ],
            'support_meta' => '<p>'.fake()->sentence().'</p>',
            'status' => fake()->randomElement(IntegrationStatus::cases()),
        ];
    }
}
