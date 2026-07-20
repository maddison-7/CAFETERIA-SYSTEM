<?php

namespace App\Providers;

use App\Models\FoodItem;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Policies\FoodItemPolicy;
use App\Policies\OrderPolicy;
use App\Policies\PaymentPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(FoodItem::class, FoodItemPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Payment::class, PaymentPolicy::class);
        Gate::policy(User::class, UserPolicy::class);

        // Bare permission-name abilities like 'reports.view', 'inventory.view', and
        // 'inventory.manage' need no Gate::define — Spatie's own Gate::before hook
        // resolves any ability matching a row in the permissions table directly.
    }
}
