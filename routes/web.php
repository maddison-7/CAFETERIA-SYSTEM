<?php

use App\Http\Controllers\BillingController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FoodItemController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MealPlanController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('foods', FoodItemController::class)->middleware('permission:foods.view|foods.manage');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index')->middleware('permission:orders.view');
    Route::patch('/orders/{order}/confirm', [OrderController::class, 'confirm'])->name('orders.confirm')->middleware('permission:orders.confirm');
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index')->middleware('permission:payments.view');
    Route::resource('inventory', InventoryController::class)->except(['show', 'edit', 'update', 'destroy'])->middleware('permission:inventory.view|inventory.manage');
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index')->middleware('permission:users.manage');
    Route::patch('/users/{user}/role', [UserManagementController::class, 'updateRole'])->name('users.role.update')->middleware('permission:users.manage');
    Route::post('/customer/orders', [CustomerController::class, 'storeOrder'])->name('customer.orders.store');
    Route::get('/customer/orders/{order}/receipt', [CustomerController::class, 'receipt'])->name('customer.orders.receipt');
    Route::post('/customer/orders/{order}/pay', [CustomerController::class, 'payOrder'])->name('customer.orders.pay');
    Route::post('/customer/orders/{order}/pay/mobile-money', [CustomerController::class, 'payWithMobileMoney'])->name('customer.orders.pay.mobile-money');
    Route::post('/customer/meal-plans/{mealPlan}/subscribe', [CustomerController::class, 'subscribeMealPlan'])->name('customer.meal-plans.subscribe');
    Route::post('/customer/meal-plan-subscriptions/{subscription}/renew', [CustomerController::class, 'renewMealPlan'])->name('customer.meal-plan-subscriptions.renew');

    Route::get('/reports', [ReportController::class, 'sales'])->name('reports.sales')->middleware('permission:reports.view');
    Route::get('/reports/demand-prediction', [ReportController::class, 'demandPrediction'])->name('reports.demand-prediction')->middleware('permission:reports.view');
    Route::get('/api/demand-prediction', [ReportController::class, 'apiDemandPrediction'])->name('api.demand-prediction')->middleware('permission:reports.view');

    Route::resource('coupons', CouponController::class)->only(['index', 'create', 'store', 'destroy'])->middleware('permission:coupons.manage');
    Route::resource('meal-plans', MealPlanController::class)->only(['index', 'create', 'store', 'destroy'])->middleware('permission:meal_plans.manage');

    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index')->middleware('permission:platform.manage');
    Route::patch('/billing/{tenant}', [BillingController::class, 'update'])->name('billing.update')->middleware('permission:platform.manage');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';
