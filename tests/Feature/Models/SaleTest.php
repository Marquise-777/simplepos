<?php

use App\Models\Customer;
use App\Models\Sale;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\QueryException;

test('removing a customer keeps their sales as walk-in sales', function () {
    $shop = Shop::factory()->create();
    $user = User::factory()->for($shop)->create();
    $customer = Customer::factory()->for($shop)->create();
    $sale = Sale::factory()->for($shop)->for($user)->for($customer)->create();

    $customer->forceDelete();

    $this->assertModelExists($sale);
    expect($sale->fresh()->customer_id)->toBeNull();
});

test('a user with sales cannot be removed', function () {
    $shop = Shop::factory()->create();
    $user = User::factory()->for($shop)->create();
    $sale = Sale::factory()->for($shop)->for($user)->create();

    expect(fn () => $user->forceDelete())->toThrow(QueryException::class);

    $this->assertModelExists($user);
    $this->assertModelExists($sale);
});
