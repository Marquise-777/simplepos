<?php

use App\Models\PaymentInstallment;
use App\Models\PaymentPlan;
use App\Models\Sale;
use App\Models\Shop;
use App\Models\User;

test('credit reminders leave out installments of cancelled plans', function () {
    $shop = Shop::factory()->setupComplete()->create();
    $user = User::factory()->for($shop)->create(['role' => 'owner']);
    $activeSale = Sale::factory()->for($shop)->for($user)->create(['status' => 'completed']);
    $activeInstallment = PaymentInstallment::factory()
        ->for(PaymentPlan::factory()->for($activeSale))
        ->create(['due_date' => today()]);
    $cancelledSale = Sale::factory()->for($shop)->for($user)->create(['status' => 'cancelled']);
    PaymentInstallment::factory()
        ->for(PaymentPlan::factory()->for($cancelledSale)->cancelled())
        ->create(['due_date' => today()]);

    $response = $this->actingAs($user)->getJson(route('notifications.index'));

    $response->assertJsonPath('notifications.*.installment_id', [$activeInstallment->id]);
});
