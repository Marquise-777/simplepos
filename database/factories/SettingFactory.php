<?php

namespace Database\Factories;

use App\Models\Setting;
use App\Models\Shop;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Setting>
 */
class SettingFactory extends Factory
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
            'business_name' => fake()->company(),
            'invoice_prefix' => 'INV',
            'invoice_template' => 'classic',
            'paper_size' => 'a4',
            'currency' => '₹',
            'timezone' => 'Asia/Kolkata',
            'date_format' => 'd M Y',
            'primary_color' => '#2563eb',
        ];
    }
}
