<?php

namespace App\Services;

use App\Models\FoodItem;
use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Validation\ValidationException;

class PlanLimits
{
    private const LIMITS = [
        'free' => ['food_items' => 10, 'orders_per_month' => 100],
        'standard' => ['food_items' => 50, 'orders_per_month' => 1000],
        'premium' => ['food_items' => null, 'orders_per_month' => null],
    ];

    public static function assertWithinLimit(Tenant $tenant, string $resource): void
    {
        $limit = self::LIMITS[$tenant->plan][$resource] ?? null;

        if ($limit === null) {
            return;
        }

        $current = match ($resource) {
            'food_items' => FoodItem::count(),
            'orders_per_month' => Order::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            default => 0,
        };

        if ($current >= $limit) {
            throw ValidationException::withMessages([
                $resource => "Your {$tenant->plan} plan allows up to {$limit} ".str_replace('_', ' ', $resource).'. Upgrade your plan to add more.',
            ]);
        }
    }
}
