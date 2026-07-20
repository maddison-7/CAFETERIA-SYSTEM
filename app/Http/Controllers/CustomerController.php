<?php

namespace App\Http\Controllers;

use App\Events\LowStockAlert;
use App\Models\Coupon;
use App\Models\FoodItem;
use App\Models\InventoryTransaction;
use App\Models\LoyaltyTransaction;
use App\Models\MealPlan;
use App\Models\MealPlanSubscription;
use App\Models\Order;
use App\Models\Payment;
use App\Services\MobileMoneyService;
use App\Services\PlanLimits;
use App\Services\RecommendationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CustomerController extends Controller
{
    private const POINTS_EARNED_PER_TZS = 1000; // 1 point per 1000 TZS paid
    private const POINT_VALUE_TZS = 10;         // 1 point redeems for 10 TZS off

    public function dashboard(Request $request): View
    {
        $foods = FoodItem::with('category')->where('quantity', '>', 0)->latest()->get();
        $orders = Order::with('items.foodItem', 'coupon')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();
        $mealPlans = MealPlan::where('active', true)->get();
        $subscription = MealPlanSubscription::with('mealPlan')
            ->where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->latest()
            ->first();
        $loyaltyBalance = LoyaltyTransaction::balanceFor($request->user()->id);

        $recommendations = new RecommendationService;
        $personalPicks = $recommendations->personalPicks($request->user());
        $trending = $recommendations->trendingForTenant();

        return view('customers.dashboard', compact(
            'foods', 'orders', 'mealPlans', 'subscription', 'loyaltyBalance', 'personalPicks', 'trending'
        ));
    }

    public function storeOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.food_item_id' => ['required', 'integer', 'exists:food_items,id', 'distinct'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'redeem_points' => ['nullable', 'integer', 'min:0'],
            'use_meal_plan' => ['nullable', 'boolean'],
        ]);

        $lowStockFoodIds = [];

        try {
            $order = DB::transaction(function () use ($request, $validated, &$lowStockFoodIds): Order {
                if (app()->bound('currentTenant') && app('currentTenant')) {
                    PlanLimits::assertWithinLimit(app('currentTenant'), 'orders_per_month');
                }

                $foodIds = collect($validated['items'])->pluck('food_item_id');
                $foods = FoodItem::whereIn('id', $foodIds)->lockForUpdate()->get()->keyBy('id');

                $total = 0;
                $itemCount = 0;
                foreach ($validated['items'] as $line) {
                    $food = $foods->get($line['food_item_id']);

                    if ($food->quantity < $line['quantity']) {
                        throw ValidationException::withMessages([
                            'items' => 'Only '.$food->quantity.' item(s) available for '.$food->food_name.'.',
                        ]);
                    }

                    $total += $food->price * $line['quantity'];
                    $itemCount += $line['quantity'];
                }

                $paidViaMealPlan = false;
                $subscription = null;

                if ($request->boolean('use_meal_plan')) {
                    $subscription = MealPlanSubscription::where('user_id', $request->user()->id)
                        ->where('status', 'active')
                        ->lockForUpdate()
                        ->first();

                    if (! $subscription || ! $subscription->isUsable() || $subscription->credits_remaining < $itemCount) {
                        throw ValidationException::withMessages([
                            'items' => 'Your meal plan does not have enough credits remaining for this order.',
                        ]);
                    }

                    $paidViaMealPlan = true;
                }

                $discount = 0;
                $coupon = null;

                if (! $paidViaMealPlan && ! empty($validated['coupon_code'])) {
                    $coupon = Coupon::where('code', $validated['coupon_code'])->lockForUpdate()->first();

                    if (! $coupon || ! $coupon->isRedeemable()) {
                        throw ValidationException::withMessages([
                            'coupon_code' => 'This coupon code is invalid or no longer redeemable.',
                        ]);
                    }

                    $discount = $coupon->discountFor($total);
                }

                $afterCoupon = max($total - $discount, 0);
                $pointsRedeemed = 0;
                $pointsValue = 0;

                if (! $paidViaMealPlan && ! empty($validated['redeem_points'])) {
                    $balance = LoyaltyTransaction::balanceFor($request->user()->id);
                    $pointsRedeemed = min($validated['redeem_points'], $balance);
                    $pointsValue = min($pointsRedeemed * self::POINT_VALUE_TZS, $afterCoupon);
                    $pointsRedeemed = (int) ($pointsValue / self::POINT_VALUE_TZS);
                }

                $payable = $paidViaMealPlan ? 0 : max($afterCoupon - $pointsValue, 0);

                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'total_amount' => $payable,
                    'status' => 'Pending',
                    'coupon_id' => $coupon?->id,
                    'discount_amount' => $discount,
                    'loyalty_points_redeemed' => $pointsRedeemed,
                    'paid_via_meal_plan' => $paidViaMealPlan,
                ]);

                foreach ($validated['items'] as $line) {
                    $food = $foods->get($line['food_item_id']);

                    $order->items()->create([
                        'food_item_id' => $food->id,
                        'quantity' => $line['quantity'],
                        'price' => $food->price,
                    ]);

                    $food->decrement('quantity', $line['quantity']);
                    $freshFood = $food->fresh();

                    InventoryTransaction::create([
                        'food_item_id' => $food->id,
                        'type' => 'sale',
                        'quantity_change' => -$line['quantity'],
                        'quantity_after' => $freshFood->quantity,
                        'user_id' => null,
                        'note' => 'Order #'.$order->id,
                    ]);

                    if ($freshFood->quantity <= $freshFood->low_stock_threshold) {
                        $lowStockFoodIds[] = $freshFood->id;
                    }
                }

                if ($paidViaMealPlan && $subscription) {
                    $subscription->decrement('credits_remaining', $itemCount);
                }

                if ($coupon) {
                    $coupon->increment('used_count');
                }

                if ($pointsRedeemed > 0) {
                    $newBalance = LoyaltyTransaction::balanceFor($request->user()->id) - $pointsRedeemed;
                    LoyaltyTransaction::create([
                        'user_id' => $request->user()->id,
                        'order_id' => $order->id,
                        'type' => 'redeem',
                        'points_change' => -$pointsRedeemed,
                        'points_after' => $newBalance,
                        'note' => 'Redeemed on Order #'.$order->id,
                    ]);
                }

                if (! $paidViaMealPlan && $payable > 0) {
                    $earned = (int) floor($payable / self::POINTS_EARNED_PER_TZS);

                    if ($earned > 0) {
                        $newBalance = LoyaltyTransaction::balanceFor($request->user()->id) + $earned;
                        LoyaltyTransaction::create([
                            'user_id' => $request->user()->id,
                            'order_id' => $order->id,
                            'type' => 'earn',
                            'points_change' => $earned,
                            'points_after' => $newBalance,
                            'note' => 'Earned on Order #'.$order->id,
                        ]);
                    }
                }

                return $order;
            });
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        foreach (array_unique($lowStockFoodIds) as $foodId) {
            $food = FoodItem::find($foodId);

            if ($food) {
                broadcast(new LowStockAlert($food));
            }
        }

        return redirect()
            ->route('dashboard')
            ->with('success', 'Your order #'.$order->id.' has been placed successfully.');
    }

    public function subscribeMealPlan(Request $request, MealPlan $mealPlan): RedirectResponse
    {
        abort_unless($mealPlan->active, 404);

        $existing = MealPlanSubscription::where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->first();

        if ($existing) {
            return back()->withErrors(['meal_plan' => 'You already have an active meal plan. Cancel or exhaust it before subscribing to a new one.']);
        }

        MealPlanSubscription::create([
            'user_id' => $request->user()->id,
            'meal_plan_id' => $mealPlan->id,
            'credits_remaining' => $mealPlan->meal_credits,
            'status' => 'active',
            'started_at' => now(),
            'renews_at' => now()->addDays($mealPlan->duration_days),
        ]);

        return redirect()->route('dashboard')->with('success', 'Subscribed to '.$mealPlan->name.'.');
    }

    public function renewMealPlan(Request $request, MealPlanSubscription $subscription): RedirectResponse
    {
        abort_unless($subscription->user_id === $request->user()->id, 403);

        $subscription->update([
            'credits_remaining' => $subscription->mealPlan->meal_credits,
            'status' => 'active',
            'renews_at' => now()->addDays($subscription->mealPlan->duration_days),
        ]);

        return redirect()->route('dashboard')->with('success', 'Your meal plan has been renewed.');
    }

    public function payOrder(Request $request, Order $order): View
    {
        abort_unless($request->user()->id === $order->user_id, 403);
        abort_if(strtolower($order->status) === 'confirmed', 403, 'Order already confirmed');

        $payment = Payment::where('order_id', $order->id)->first();

        return view('customers.pay', compact('order', 'payment'));
    }

    public function payWithMobileMoney(Request $request, Order $order): RedirectResponse
    {
        abort_unless($request->user()->id === $order->user_id, 403);

        $validated = $request->validate([
            'mobile_money_provider' => ['required', 'string', 'in:M-Pesa,Tigo Pesa,Airtel Money,Halo Pesa'],
            'mobile_money_number' => ['required', 'string', 'regex:/^[0-9]{10}$/'],
            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        $mobileMoney = new MobileMoneyService;

        $paymentResult = $mobileMoney->processPayment([
            'provider' => $validated['mobile_money_provider'],
            'number' => $validated['mobile_money_number'],
            'amount' => $validated['amount'],
            'reference' => 'ORDER-'.$order->id,
        ]);

        if ($paymentResult['success']) {
            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'amount' => $validated['amount'],
                    'payment_method' => 'Mobile Money',
                    'mobile_money_provider' => $validated['mobile_money_provider'],
                    'mobile_money_number' => $validated['mobile_money_number'],
                    'transaction_id' => $paymentResult['transaction_id'],
                    'status' => 'completed',
                ]
            );

            $order->update(['status' => 'Paid']);

            return redirect()
                ->route('dashboard')
                ->with('success', 'Payment processed successfully. Your order is now confirmed.');
        }

        return back()->withErrors(['payment' => $paymentResult['message']]);
    }

    public function receipt(Request $request, Order $order): Response
    {
        abort_unless($request->user()->id === $order->user_id, 403);

        $order->load('user', 'items.foodItem', 'coupon');

        $qrPayload = implode("\n", [
            'Cafeteria MIS Receipt',
            'Order #'.$order->id,
            'Customer: '.$order->user?->name,
            'Status: '.$order->status,
            'Total: TZS '.number_format($order->total_amount, 2),
            'Date: '.$order->created_at?->format('Y-m-d H:i'),
        ]);
        $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data='.rawurlencode($qrPayload);

        return response()
            ->view('customers.receipt', compact('order', 'qrCodeUrl', 'qrPayload'))
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="cafeteria-receipt-'.$order->id.'.html"');
    }
}
