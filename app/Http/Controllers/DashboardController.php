<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\FoodItem;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()?->isCustomer()) {
            return app(CustomerController::class)->dashboard($request);
        }

        $chartLabels = [];
        $chartData = [];

        for ($daysAgo = 6; $daysAgo >= 0; $daysAgo--) {
            $date = Carbon::today()->subDays($daysAgo);
            $chartLabels[] = $date->format('D');
            $chartData[] = (float) Order::whereDate('created_at', $date)->sum('total_amount');
        }

        $popularItems = OrderItem::with('foodItem')
            ->whereHas('order')
            ->selectRaw('food_item_id, SUM(quantity) as ordered_quantity')
            ->groupBy('food_item_id')
            ->orderByDesc('ordered_quantity')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'sales' => Order::sum('total_amount'),
            'dailySales' => Order::whereDate('created_at', Carbon::today())->sum('total_amount'),
            'orders' => Order::count(),
            'pendingOrders' => Order::where('status', 'Pending')->count(),
            'foods' => FoodItem::count(),
            'availableStock' => FoodItem::sum('quantity'),
            'lowStockFoods' => FoodItem::whereColumn('quantity', '<=', 'low_stock_threshold')->orderBy('quantity')->get(),
            'popularItems' => $popularItems,
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
        ]);
    }
}
