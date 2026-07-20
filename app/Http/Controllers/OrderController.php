<?php

namespace App\Http\Controllers;

use App\Events\OrderStatusUpdated;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Order::class);

        $orders = Order::with('user', 'payment')->latest()->get();

        return view('orders.index', compact('orders'));
    }

    public function confirm(Order $order)
    {
        $this->authorize('confirm', $order);

        if (strtolower($order->status) !== 'confirmed') {
            $order->update([
                'status' => 'Confirmed',
            ]);

            broadcast(new OrderStatusUpdated($order));
        }

        Payment::firstOrCreate(
            ['order_id' => $order->id],
            [
                'amount' => $order->total_amount,
                'payment_method' => 'Cash',
            ]
        );

        return redirect()
            ->route('orders.index')
            ->with('success', 'Order #'.$order->id.' has been confirmed.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
