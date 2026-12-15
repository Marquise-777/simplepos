<?php

use App\Models\PaymentPlan;
use App\Models\Sale;
use App\Models\Setting;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('authenticated user can view sales index', function () {
    $shop = Shop::factory()->create(['is_setup_complete' => true]);
    $user = User::factory()->create([
        'shop_id' => $shop->id,
        'role' => 'cashier',
    ]);

    $this->actingAs($user);

    $response = $this->get('/sales');

    $response->assertStatus(200);
    $response->assertViewIs('sales.index');
});

test('authenticated user can view sales create page', function () {
    $shop = Shop::factory()->create(['is_setup_complete' => true]);
    $user = User::factory()->create([
        'shop_id' => $shop->id,
        'role' => 'cashier',
    ]);

    $this->actingAs($user);

    $response = $this->get('/sales/create');

    $response->assertStatus(200);
    $response->assertViewIs('sales.create');
});

test('sales index renders a single working filter toolbar and selection state', function () {
    $shop = Shop::factory()->create(['is_setup_complete' => true]);
    $user = User::factory()->create([
        'shop_id' => $shop->id,
        'role' => 'cashier',
    ]);

    $this->actingAs($user);

    $response = $this->get('/sales');

    $content = $response->getContent();

    expect(strpos($content, 'Search invoice, customer...'))->not->toBeFalse()
        ->and(substr_count($content, 'Search invoice, customer...'))->toBe(1)
        ->and(substr_count($content, 'All Status'))->toBe(1)
        ->and(substr_count($content, 'Filter'))->toBe(1)
        ->and(str_contains($content, 'toggleAll($event)'))->toBeTrue()
        ->and(str_contains($content, 'sale_ids[]'))->toBeTrue();
});

test('saving a draft records no payment and opens no credit plan', function () {
    $shop = Shop::factory()->setupComplete()->create();
    Setting::factory()->for($shop)->create();
    $user = User::factory()->for($shop)->create(['role' => 'cashier']);

    $this->actingAs($user)->post(route('sales.store'), [
        'payment_method' => 'cash',
        'amount_paid' => 300,
        'invoice_date' => '2026-12-15',
        'status' => 'draft',
        'items' => [['item_name' => 'Rice', 'quantity' => 2, 'rate' => 500]],
    ]);

    $sale = Sale::sole();
    expect($sale->status)->toBe('draft');
    expect($sale->payments()->count())->toBe(0);
    expect($sale->paymentPlan()->exists())->toBeFalse();
});

test('completing a partly paid sale opens a credit plan for the unpaid balance', function () {
    $shop = Shop::factory()->setupComplete()->create();
    Setting::factory()->for($shop)->create();
    $user = User::factory()->for($shop)->create(['role' => 'cashier']);

    $this->actingAs($user)->post(route('sales.store'), [
        'payment_method' => 'cash',
        'amount_paid' => 300,
        'invoice_date' => '2026-12-15',
        'status' => 'completed',
        'items' => [['item_name' => 'Rice', 'quantity' => 2, 'rate' => 500]],
    ]);

    $sale = Sale::sole();
    expect($sale->payments()->sum('amount'))->toEqual(300);
    expect($sale->paymentPlan)
        ->down_payment->toBe('300.00')
        ->total_payable->toBe('700.00');
});

test('cancelling or refunding a sale cancels its active credit plan', function (string $routeName, string $expectedStatus) {
    $shop = Shop::factory()->setupComplete()->create();
    $user = User::factory()->for($shop)->create(['role' => 'owner']);
    $sale = Sale::factory()->for($shop)->for($user)->create(['status' => 'completed']);
    $plan = PaymentPlan::factory()->for($sale)->create();

    $this->actingAs($user)->post(route($routeName, $sale));

    expect($sale->fresh()->status)->toBe($expectedStatus);
    expect($plan->fresh()->status)->toBe('cancelled');
})->with([
    'cancel' => ['sales.cancel', 'cancelled'],
    'refund' => ['sales.refund', 'refunded'],
]);

test('cancelling a sale keeps a completed credit plan completed', function () {
    $shop = Shop::factory()->setupComplete()->create();
    $user = User::factory()->for($shop)->create(['role' => 'owner']);
    $sale = Sale::factory()->for($shop)->for($user)->create(['status' => 'completed']);
    $plan = PaymentPlan::factory()->for($sale)->create(['status' => 'completed']);

    $this->actingAs($user)->post(route('sales.cancel', $sale));

    expect($plan->fresh()->status)->toBe('completed');
});

test('rejects cancelling a sale that is already refunded', function () {
    $shop = Shop::factory()->setupComplete()->create();
    $user = User::factory()->for($shop)->create(['role' => 'owner']);
    $sale = Sale::factory()->for($shop)->for($user)->create(['status' => 'refunded']);

    $response = $this->actingAs($user)->post(route('sales.cancel', $sale));

    $response->assertSessionHas('error', 'Only draft or completed sales can be cancelled.');
    expect($sale->fresh()->status)->toBe('refunded');
});

test('rejects refunding a sale that is not completed', function (string $status) {
    $shop = Shop::factory()->setupComplete()->create();
    $user = User::factory()->for($shop)->create(['role' => 'owner']);
    $sale = Sale::factory()->for($shop)->for($user)->create(['status' => $status]);

    $response = $this->actingAs($user)->post(route('sales.refund', $sale));

    $response->assertSessionHas('error', 'Only completed sales can be refunded.');
    expect($sale->fresh()->status)->toBe($status);
})->with(['draft', 'cancelled', 'refunded']);

test('bulk deleting sales cancels their active credit plans', function () {
    $shop = Shop::factory()->setupComplete()->create();
    $user = User::factory()->for($shop)->create(['role' => 'owner']);
    $sale = Sale::factory()->for($shop)->for($user)->create(['status' => 'completed']);
    $plan = PaymentPlan::factory()->for($sale)->create();

    $this->actingAs($user)->delete(route('sales.bulk-delete'), ['sale_ids' => [$sale->id]]);

    $this->assertSoftDeleted($sale);
    expect($plan->fresh()->status)->toBe('cancelled');
});
