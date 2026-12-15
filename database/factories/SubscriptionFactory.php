<?php

namespace Database\Factories;

use App\Models\Shop;
use App\Models\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subscription>
 */
class SubscriptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'shop_id' => Shop::factory(),
            'plan_name' => fake()->randomElement(['basic', 'standard', 'premium']),
            'amount' => fake()->numberBetween(199, 999),
            'billing_cycle' => 'monthly',
            'starts_at' => today(),
            'expires_at' => today()->addMonth(),
            'status' => 'active',
        ];
    }

    /**
     * Indicate that the subscription has expired.
     */
    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'starts_at' => today()->subMonths(2),
            'expires_at' => today()->subMonth(),
            'status' => 'expired',
        ]);
    }
}
