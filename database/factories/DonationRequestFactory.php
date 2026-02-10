<?php

namespace Database\Factories;

use App\DonationCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DonationRequest>
 */
class DonationRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = DonationCategory::toArray();
        $targetAmount = $this->faker->numberBetween(100, 10000);
        $currentAmount = $this->faker->numberBetween(0, $targetAmount);

        return [
            'user_id' => User::factory(),
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->paragraphs(3, true),
            'category' => $this->faker->randomElement($categories),
            'target_amount' => $targetAmount,
            'current_amount' => $currentAmount,
            'status' => $this->faker->randomElement(['active', 'completed', 'expired']),
        ];
    }

    /**
     * Indicate that the donation request is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    /**
     * Indicate that the donation request is completed.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'current_amount' => $attributes['target_amount'],
        ]);
    }
}
