<?php

use App\Models\AdminUser;
use App\Models\Subscription;

test('monthly revenue spreads quarterly and yearly plans across their months', function () {
    $admin = AdminUser::factory()->create();
    Subscription::factory()->create(['billing_cycle' => 'monthly', 'amount' => 300]);
    Subscription::factory()->create(['billing_cycle' => 'quarterly', 'amount' => 900]);
    Subscription::factory()->create(['billing_cycle' => 'yearly', 'amount' => 1200]);
    Subscription::factory()->expired()->create(['billing_cycle' => 'monthly', 'amount' => 500]);

    $response = $this->actingAs($admin, 'admin')->get(route('admin.dashboard'));

    $response->assertViewHas('stats', fn (array $stats) => $stats['monthly_revenue'] === 700.0);
});
