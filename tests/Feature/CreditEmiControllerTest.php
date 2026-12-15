<?php

use App\Models\PaymentInstallment;
use App\Models\PaymentPlan;
use App\Models\Sale;
use App\Models\SalePayment;
use App\Models\Shop;
use App\Models\User;

describe('show', function () {
    test('outstanding balance excludes the down payment', function () {
        $shop = Shop::factory()->setupComplete()->create();
        $user = User::factory()->for($shop)->create(['role' => 'owner']);
        $sale = Sale::factory()->for($shop)->for($user)->create(['grand_total' => 1000, 'status' => 'completed']);
        $sale->payments()->create(['amount' => 400, 'payment_method' => 'cash', 'paid_at' => now()]);
        $sale->payments()->create(['amount' => 200, 'payment_method' => 'cash', 'paid_at' => now()]);
        $plan = PaymentPlan::factory()->for($sale)->create(['down_payment' => 400, 'total_payable' => 600]);
        PaymentInstallment::factory()->for($plan)->create(['amount' => 600, 'paid_amount' => 200, 'status' => 'partial']);

        $response = $this->actingAs($user)->get(route('credit-emi.show', $plan));

        $response->assertViewHas('paid', 200.0);
        $response->assertViewHas('outstanding', 400.0);
    });
});

describe('index', function () {
    test('outstanding total excludes down payments and cancelled plans', function () {
        $shop = Shop::factory()->setupComplete()->create();
        $user = User::factory()->for($shop)->create(['role' => 'owner']);
        $sale = Sale::factory()->for($shop)->for($user)->create(['grand_total' => 1000, 'status' => 'completed']);
        $sale->payments()->create(['amount' => 400, 'payment_method' => 'cash', 'paid_at' => now()]);
        $activePlan = PaymentPlan::factory()->for($sale)->create(['down_payment' => 400, 'total_payable' => 600]);
        PaymentInstallment::factory()->for($activePlan)->create(['amount' => 600]);
        $cancelledSale = Sale::factory()->for($shop)->for($user)->create(['status' => 'cancelled']);
        $cancelledPlan = PaymentPlan::factory()->for($cancelledSale)->cancelled()->create(['total_payable' => 500]);
        PaymentInstallment::factory()->for($cancelledPlan)->create(['amount' => 500, 'due_date' => today()->subDay()]);

        $response = $this->actingAs($user)->get(route('credit-emi.index'));

        $response->assertViewHas('outstanding', 600.0);
        $response->assertViewHas('overdue', 0);
    });
});

describe('recordPayment', function () {
    test('a partial payment keeps the plan active even after a down payment', function () {
        $shop = Shop::factory()->setupComplete()->create();
        $user = User::factory()->for($shop)->create(['role' => 'owner']);
        $sale = Sale::factory()->for($shop)->for($user)->create(['grand_total' => 1000, 'status' => 'completed']);
        $sale->payments()->create(['amount' => 400, 'payment_method' => 'cash', 'paid_at' => now()]);
        $plan = PaymentPlan::factory()->for($sale)->create(['down_payment' => 400, 'total_payable' => 600]);
        $installment = PaymentInstallment::factory()->for($plan)->create(['amount' => 600]);

        $response = $this->actingAs($user)->post(route('credit-emi.payment', $plan), [
            'installment_id' => $installment->id,
            'amount' => 200,
            'payment_method' => 'upi',
        ]);

        $response->assertSessionHas('success', 'Payment recorded successfully.');
        expect($installment->fresh())
            ->status->toBe('partial')
            ->paid_amount->toBe('200.00')
            ->paid_at->toBeNull();
        expect($plan->fresh()->status)->toBe('active');
        $this->assertDatabaseHas('sale_payments', ['sale_id' => $sale->id, 'amount' => 200, 'payment_method' => 'upi']);
    });

    test('paying the last installment completes the plan', function () {
        $shop = Shop::factory()->setupComplete()->create();
        $user = User::factory()->for($shop)->create(['role' => 'owner']);
        $sale = Sale::factory()->for($shop)->for($user)->create(['status' => 'completed']);
        $plan = PaymentPlan::factory()->for($sale)->create(['total_payable' => 600]);
        PaymentInstallment::factory()->for($plan)->create(['amount' => 300, 'paid_amount' => 300, 'status' => 'paid']);
        $installment = PaymentInstallment::factory()->for($plan)->create(['amount' => 300, 'paid_amount' => 100, 'status' => 'partial']);

        $this->actingAs($user)->post(route('credit-emi.payment', $plan), [
            'installment_id' => $installment->id,
            'amount' => 200,
            'payment_method' => 'cash',
        ]);

        expect($installment->fresh())
            ->status->toBe('paid')
            ->paid_at->not->toBeNull();
        expect($plan->fresh()->status)->toBe('completed');
    });

    test('rejects a payment larger than the installment balance', function () {
        $shop = Shop::factory()->setupComplete()->create();
        $user = User::factory()->for($shop)->create(['role' => 'owner']);
        $sale = Sale::factory()->for($shop)->for($user)->create(['status' => 'completed']);
        $plan = PaymentPlan::factory()->for($sale)->create(['total_payable' => 600]);
        $installment = PaymentInstallment::factory()->for($plan)->create(['amount' => 600, 'paid_amount' => 450, 'status' => 'partial']);

        $response = $this->actingAs($user)->post(route('credit-emi.payment', $plan), [
            'installment_id' => $installment->id,
            'amount' => 150.01,
            'payment_method' => 'cash',
        ]);

        $response->assertSessionHas('error', 'Payment cannot be greater than the installment balance.');
        expect($installment->fresh()->paid_amount)->toBe('450.00');
        expect(SalePayment::count())->toBe(0);
    });

    test('rejects a payment on a cancelled plan', function () {
        $shop = Shop::factory()->setupComplete()->create();
        $user = User::factory()->for($shop)->create(['role' => 'owner']);
        $sale = Sale::factory()->for($shop)->for($user)->create(['status' => 'cancelled']);
        $plan = PaymentPlan::factory()->for($sale)->cancelled()->create(['total_payable' => 600]);
        $installment = PaymentInstallment::factory()->for($plan)->create(['amount' => 600]);

        $response = $this->actingAs($user)->post(route('credit-emi.payment', $plan), [
            'installment_id' => $installment->id,
            'amount' => 100,
            'payment_method' => 'cash',
        ]);

        $response->assertSessionHas('error', 'Payments can only be recorded on an active plan.');
        expect($installment->fresh()->paid_amount)->toBe('0.00');
        expect(SalePayment::count())->toBe(0);
    });
});
