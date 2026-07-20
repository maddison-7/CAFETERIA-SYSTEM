<?php

namespace App\Services;

use App\Models\FoodItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Statistical recommendations — plain SQL/Eloquent aggregation over order
 * history, same rigor tier as ReportController::calculateDemandPredictions().
 * No ML library, no external API calls.
 *
 * Every query here goes through an Eloquent relationship (whereHas('order'))
 * rather than a raw join, so it automatically inherits Order's tenant global
 * scope — OrderItem itself carries no tenant_id, so bypassing the
 * relationship here would leak recommendations across tenants (the same
 * class of bug already found and fixed in PaymentController/DashboardController).
 */
class RecommendationService
{
    public function trendingForTenant(int $limit = 6): Collection
    {
        return FoodItem::query()
            ->withCount(['orderItems as recent_orders' => function ($query) {
                $query->whereHas('order', fn ($q) => $q->where('created_at', '>=', now()->subDays(14)));
            }])
            ->having('recent_orders', '>', 0)
            ->orderByDesc('recent_orders')
            ->limit($limit)
            ->get();
    }

    public function personalPicks(User $user, int $limit = 4): Collection
    {
        $lastOrder = Order::where('user_id', $user->id)->latest()->first();
        $excludeIds = $lastOrder ? $lastOrder->items()->pluck('food_item_id') : collect();

        $foodIds = OrderItem::select('food_item_id')
            ->selectRaw('SUM(quantity) as total_qty')
            ->whereHas('order', fn ($q) => $q->where('user_id', $user->id))
            ->when($excludeIds->isNotEmpty(), fn ($q) => $q->whereNotIn('food_item_id', $excludeIds))
            ->groupBy('food_item_id')
            ->orderByDesc('total_qty')
            ->limit($limit)
            ->pluck('food_item_id');

        if ($foodIds->isEmpty()) {
            return collect();
        }

        $foods = FoodItem::whereIn('id', $foodIds)->where('quantity', '>', 0)->get()->keyBy('id');

        return $foodIds->map(fn ($id) => $foods->get($id))->filter()->values();
    }

    public function frequentlyBoughtTogether(int $foodItemId, int $limit = 3): Collection
    {
        $orderIds = OrderItem::where('food_item_id', $foodItemId)
            ->whereHas('order')
            ->pluck('order_id');

        if ($orderIds->isEmpty()) {
            return collect();
        }

        $pairedIds = OrderItem::whereIn('order_id', $orderIds)
            ->where('food_item_id', '!=', $foodItemId)
            ->select('food_item_id')
            ->selectRaw('COUNT(*) as pair_count')
            ->groupBy('food_item_id')
            ->orderByDesc('pair_count')
            ->limit($limit)
            ->pluck('food_item_id');

        return FoodItem::whereIn('id', $pairedIds)->where('quantity', '>', 0)->get();
    }
}
