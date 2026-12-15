<?php

use App\Models\PaymentInstallment;
use App\Models\PaymentPlan;
use App\Models\Sale;
use App\Models\Shop;
use App\Models\User;

test('corrects plan statuses when run with apply', function (string $saleStatus, bool $isSaleDeleted, string $planStatus, string $installmentStatus, string $expectedStatus) {
    $shop = Shop::factory()->create();
    $user = User::factory()->for($shop)->create();
    $sale = Sale::factory()->for($shop)->for($user)->create(['status' => $saleStatus]);
    $plan = PaymentPlan::factory()->for($sale)->create(['status' => $planStatus]);
    PaymentInstallment::factory()->for($plan)->create(['status' => $installmentStatus]);
    if ($isSaleDeleted) {
        $sale->delete();
    }

    $this->artisan('app:repair-credit-plans', ['--apply' => true])->assertSuccessful();

    expect($plan->fresh()->status)->toBe($expectedStatus);
})->with([
    'completed too early is reopened' => ['completed', false, 'completed', 'partial', 'active'],
    'fully paid active plan is completed' => ['completed', false, 'active', 'paid', 'completed'],
    'active plan on cancelled sale is cancelled' => ['cancelled', false, 'active', 'pending', 'cancelled'],
    'active plan on refunded sale is cancelled' => ['refunded', false, 'active', 'pending', 'cancelled'],
    'active plan on draft sale is cancelled' => ['draft', false, 'active', 'pending', 'cancelled'],
    'active plan on deleted sale is cancelled' => ['completed', true, 'active', 'pending', 'cancelled'],
    'completed plan on closed sale is kept' => ['refunded', false, 'completed', 'paid', 'completed'],
    'cancelled plan is kept' => ['completed', false, 'cancelled', 'pending', 'cancelled'],
    'correct active plan is kept' => ['completed', false, 'active', 'pending', 'active'],
]);

test('changes nothing without apply', function () {
    $shop = Shop::factory()->create();
    $user = User::factory()->for($shop)->create();
    $sale = Sale::factory()->for($shop)->for($user)->create(['status' => 'completed', 'invoice_no' => 'INV-TEST-0001']);
    $plan = PaymentPlan::factory()->for($sale)->create(['status' => 'completed']);
    PaymentInstallment::factory()->for($plan)->create(['status' => 'pending']);

    $this->artisan('app:repair-credit-plans')
        ->expectsOutputToContain('INV-TEST-0001')
        ->expectsOutputToContain('Dry run: nothing was changed.')
        ->assertSuccessful();

    expect($plan->fresh()->status)->toBe('completed');
});

test('lists draft sales with payments without changing them', function () {
    $shop = Shop::factory()->create();
    $user = User::factory()->for($shop)->create();
    $sale = Sale::factory()->for($shop)->for($user)->create(['status' => 'draft', 'invoice_no' => 'INV-DRAFT-0001']);
    $payment = $sale->payments()->create(['amount' => 250, 'payment_method' => 'cash', 'paid_at' => now()]);

    $this->artisan('app:repair-credit-plans', ['--apply' => true])
        ->expectsOutputToContain('INV-DRAFT-0001')
        ->assertSuccessful();

    $this->assertModelExists($payment);
});
