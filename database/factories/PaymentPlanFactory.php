<?php

namespace Database\Factories;

use App\Models\PaymentPlan;
use App\Models\Sale;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PaymentPlan>
 */
class PaymentPlanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $principal = fake()->numberBetween(500, 5000);

        return [
            'sale_id' => Sale::factory(),
            'type' => 'mutual',
            'down_payment' => 0,
            'principal_amount' => $principal,
            'total_payable' => $principal,
            'installment_amount' => $principal,
            'installment_count' => 1,
            'frequency' => 'custom',
            'start_date' => today(),
            'status' => 'active',
        ];
    }

    /**
     * Indicate that the plan has been cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
        ]);
    }
}
