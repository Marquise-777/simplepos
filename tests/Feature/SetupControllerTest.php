<?php

use App\Models\Setting;
use App\Models\Shop;
use App\Models\User;

/**
 * @return array<string, string>
 */
function businessDetails(array $overrides = []): array
{
    return [
        'business_name' => 'Sharma Kirana',
        'owner_name' => 'Asha Sharma',
        'phone' => '9876543210',
        'email' => 'hello@sharmakirana.test',
        'gst' => '27ABCDE1234F1Z5',
        'address' => '12 Market Road',
        'city' => 'Pune',
        'state' => 'Maharashtra',
        'country' => 'India',
        ...$overrides,
    ];
}

test('saves business details to the shop and the invoice settings', function () {
    $shop = Shop::factory()->create();
    $setting = Setting::factory()->for($shop)->create(['business_name' => 'Placeholder Shop', 'gst' => null]);
    $user = User::factory()->for($shop)->create(['role' => 'owner']);

    $response = $this->actingAs($user)->post(route('setup.business.store'), businessDetails());

    $response->assertRedirect(route('setup.invoice'));
    expect($shop->fresh())
        ->name->toBe('Sharma Kirana')
        ->phone->toBe('9876543210')
        ->city->toBe('Pune');
    expect($setting->fresh())
        ->business_name->toBe('Sharma Kirana')
        ->phone->toBe('9876543210')
        ->email->toBe('hello@sharmakirana.test')
        ->address->toBe('12 Market Road')
        ->gst->toBe('27ABCDE1234F1Z5');
});

test('requires the details a shop record cannot store empty', function () {
    $shop = Shop::factory()->create(['name' => 'Original Name']);
    Setting::factory()->for($shop)->create();
    $user = User::factory()->for($shop)->create(['role' => 'owner']);

    $response = $this->actingAs($user)->post(route('setup.business.store'), [
        'business_name' => 'Sharma Kirana',
        'owner_name' => 'Asha Sharma',
    ]);

    $response->assertSessionHasErrors(['phone', 'email', 'address', 'city', 'state', 'country']);
    expect($shop->fresh()->name)->toBe('Original Name');
});

test('rejects an email that another shop already uses', function () {
    Shop::factory()->create(['email' => 'taken@shop.test']);
    $shop = Shop::factory()->create();
    Setting::factory()->for($shop)->create();
    $user = User::factory()->for($shop)->create(['role' => 'owner']);

    $response = $this->actingAs($user)->post(route('setup.business.store'), businessDetails(['email' => 'taken@shop.test']));

    $response->assertSessionHasErrors(['email' => 'The email has already been taken.']);
});

test('accepts the shop keeping its own email', function () {
    $shop = Shop::factory()->create(['email' => 'mine@shop.test']);
    Setting::factory()->for($shop)->create();
    $user = User::factory()->for($shop)->create(['role' => 'owner']);

    $response = $this->actingAs($user)->post(route('setup.business.store'), businessDetails(['email' => 'mine@shop.test']));

    $response->assertSessionHasNoErrors();
});

test('saving invoice settings marks setup complete', function () {
    $shop = Shop::factory()->create();
    Setting::factory()->for($shop)->create();
    $user = User::factory()->for($shop)->create(['role' => 'owner']);

    $response = $this->actingAs($user)->post(route('setup.invoice.store'), [
        'invoice_prefix' => 'SK',
        'invoice_template' => 'classic',
        'paper_size' => 'thermal80',
        'currency' => '₹',
        'timezone' => 'Asia/Kolkata',
        'primary_color' => '#2563eb',
    ]);

    $response->assertRedirect(route('setup.complete'));
    expect($shop->fresh()->is_setup_complete)->toBeTrue();
});
