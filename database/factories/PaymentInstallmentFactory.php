<?php

namespace Database\Factories;

use App\Models\PaymentInstallment;
use App\Models\PaymentPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PaymentInstallment>
 */
class PaymentInstallmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'payment_plan_id' => PaymentPlan::factory(),
            'due_date' => today()->addMonth(),
            'amount' => fake()->numberBetween(100, 2000),
            'paid_amount' => 0,
            'status' => 'pending',
        ];
    }
}
