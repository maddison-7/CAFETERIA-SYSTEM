<?php

namespace App\Http\Controllers;

use App\Models\FoodItem;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function sales(): View
    {
        $this->authorize('reports.view');

        $orders = Order::latest()->get();

        return view('reports.sales', compact('orders'));
    }

    public function demandPrediction(): View
    {
        $this->authorize('reports.view');

        $predictions = $this->calculateDemandPredictions();

        return view('reports.demand-prediction', compact('predictions'));
    }

    public function apiDemandPrediction(): JsonResponse
    {
        $this->authorize('reports.view');

        $predictions = $this->calculateDemandPredictions();

        return response()->json([
            'predictions' => $predictions,
            'generated_at' => now()->toIso8601String(),
        ]);
    }

    protected function calculateDemandPredictions(): array
    {
        $foodItems = FoodItem::with(['orderItems' => function ($query) {
            $query->where('created_at', '>=', Carbon::now()->subDays(30));
        }])->get();

        $predictions = [];

        foreach ($foodItems as $food) {
            $totalOrders = $food->orderItems->count();
            $avgDailyOrders = $totalOrders > 0 ? $totalOrders / 30 : 0;
            $predictedDemand = (int) round($avgDailyOrders * 1.2);

            $trend = $this->calculateTrend($food);

            $predictions[] = [
                'id' => $food->id,
                'food_name' => $food->food_name,
                'current_stock' => $food->quantity,
                'avg_daily_sales' => round($avgDailyOrders, 2),
                'predicted_daily_demand' => $predictedDemand,
                'trend' => $trend,
                'reorder_needed' => $food->quantity < $predictedDemand * 2,
            ];
        }

        usort($predictions, fn ($a, $b) => $b['predicted_daily_demand'] <=> $a['predicted_daily_demand']);

        return $predictions;
    }

    protected function calculateTrend(FoodItem $food): string
    {
        $lastWeekOrders = $food->orderItems()
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->count();

        $previousWeekOrders = $food->orderItems()
            ->whereBetween('created_at', [Carbon::now()->subDays(14), Carbon::now()->subDays(7)])
            ->count();

        if ($lastWeekOrders > $previousWeekOrders * 1.2) {
            return 'increasing';
        }
        if ($lastWeekOrders < $previousWeekOrders * 0.8) {
            return 'decreasing';
        }

        return 'stable';
    }
}
