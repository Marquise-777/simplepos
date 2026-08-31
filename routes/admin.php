<?php

use App\Http\Controllers\Admin\ActivityLogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RevenueController;
use App\Http\Controllers\Admin\ShopController;
use App\Http\Controllers\Admin\SubscriptionController;

Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])
            ->name('login');

        Route::post('/login', [AuthController::class, 'login'])
            ->name('login.submit');
    });

    Route::middleware('auth:admin')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/shops', [ShopController::class, 'index'])
            ->name('shops.index');

        Route::get('/shops/{shop}', [ShopController::class, 'show'])
            ->name('shops.show');

        Route::post('/shops/{shop}/activate', [ShopController::class, 'activate'])
            ->name('shops.activate');

        Route::post('/shops/{shop}/deactivate', [ShopController::class, 'deactivate'])
            ->name('shops.deactivate');

        Route::post('/shops/{shop}/suspend', [ShopController::class, 'suspend'])
            ->name('shops.suspend');

        Route::get('/subscriptions', [SubscriptionController::class, 'index'])
            ->name('subscriptions.index');

        Route::get('/subscriptions/create', [SubscriptionController::class, 'create'])
            ->name('subscriptions.create');

        Route::post('/subscriptions', [SubscriptionController::class, 'store'])
            ->name('subscriptions.store');
        Route::get('/revenue', [RevenueController::class, 'index'])
            ->name('revenue.index');

        Route::get('/activity-logs', [ActivityLogController::class, 'index'])
            ->name('activity-logs.index');
    });
});
