<?php

use App\Models\PaymentInstallment;
use App\Models\PaymentPlan;
use App\Models\Sale;
use App\Models\Shop;
use App\Models\User;

test('credit report outstanding excludes down payments and cancelled plans', function () {
    $shop = Shop::factory()->setupComplete()->create();
    $user = User::factory()->for($shop)->create(['role' => 'owner']);
    $sale = Sale::factory()->for($shop)->for($user)->create(['grand_total' => 1000, 'status' => 'completed']);
    $sale->payments()->create(['amount' => 400, 'payment_method' => 'cash', 'paid_at' => now()]);
    $sale->payments()->create(['amount' => 200, 'payment_method' => 'cash', 'paid_at' => now()]);
    $plan = PaymentPlan::factory()->for($sale)->create(['down_payment' => 400, 'total_payable' => 600]);
    PaymentInstallment::factory()->for($plan)->create(['amount' => 600, 'paid_amount' => 200, 'status' => 'partial']);
    $cancelledSale = Sale::factory()->for($shop)->for($user)->create(['status' => 'cancelled']);
    PaymentPlan::factory()->for($cancelledSale)->cancelled()->create(['total_payable' => 500]);

    $response = $this->actingAs($user)->get(route('reports.credit'));

    $response->assertViewHas('summary', fn (array $summary) => $summary['credit_amount'] === 600.0
        && $summary['paid_amount'] === 200.0
        && $summary['outstanding'] === 400.0
        && $summary['active_accounts'] === 1);
});
