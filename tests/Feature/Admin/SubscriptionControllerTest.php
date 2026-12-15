<?php

use App\Models\AdminUser;
use App\Models\Shop;
use App\Models\Subscription;

test('filters subscriptions by plan', function () {
    $admin = AdminUser::factory()->create();
    $premium = Subscription::factory()->create(['plan_name' => 'premium']);
    Subscription::factory()->create(['plan_name' => 'basic']);

    $response = $this->actingAs($admin, 'admin')->get(route('admin.subscriptions.index', ['plan' => 'premium']));

    $response->assertViewHas('subscriptions', fn ($subscriptions) => $subscriptions->pluck('id')->all() === [$premium->id]);
});

test('activates a subscription with its payment method', function () {
    $admin = AdminUser::factory()->create();
    $shop = Shop::factory()->create(['name' => 'Corner Store', 'status' => 'inactive']);

    $response = $this->actingAs($admin, 'admin')->post(route('admin.subscriptions.store'), [
        'shop_id' => $shop->id,
        'plan_name' => 'standard',
        'billing_cycle' => 'monthly',
        'amount' => 499,
        'starts_at' => '2026-12-15',
        'expires_at' => '2027-01-15',
        'payment_method' => 'bank_transfer',
        'paid_at' => '2026-12-15',
    ]);

    $response->assertRedirect(route('admin.subscriptions.index'));
    $this->assertDatabaseHas('subscriptions', [
        'shop_id' => $shop->id,
        'plan_name' => 'standard',
        'payment_method' => 'bank_transfer',
        'status' => 'active',
    ]);
    expect($shop->fresh()->status)->toBe('active');
    $this->assertDatabaseHas('admin_activity_logs', [
        'admin_user_id' => $admin->id,
        'description' => 'Activated standard subscription for Corner Store.',
    ]);
});
