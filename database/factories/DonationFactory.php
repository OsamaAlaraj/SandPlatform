<?php

namespace Database\Factories;

use App\Models\DonationRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Donation>
 */
class DonationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'donation_request_id' => DonationRequest::factory(),
            'donor_id' => User::factory(),
            'amount' => $this->faker->numberBetween(10, 1000),
            'message' => $this->faker->optional(0.7)->paragraph(),
        ];
    }
}
