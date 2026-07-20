<?php

namespace App\Http\Controllers;

use App\Models\FoodItem;
use App\Models\InventoryTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('inventory.view');

        $inventory = InventoryTransaction::with('foodItem', 'user')->latest()->get();

        return view('inventory.index', compact('inventory'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('inventory.manage');

        $foods = FoodItem::orderBy('food_name')->get();

        return view('inventory.create', compact('foods'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('inventory.manage');

        $validated = $request->validate([
            'food_item_id' => ['required', 'exists:food_items,id'],
            'type' => ['required', 'in:restock,adjustment,waste'],
            'quantity_change' => ['required', 'integer'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($request, $validated): void {
            $food = FoodItem::lockForUpdate()->findOrFail($validated['food_item_id']);

            $delta = $validated['type'] === 'waste'
                ? -abs($validated['quantity_change'])
                : $validated['quantity_change'];

            $food->increment('quantity', $delta);

            InventoryTransaction::create([
                'food_item_id' => $food->id,
                'type' => $validated['type'],
                'quantity_change' => $delta,
                'quantity_after' => $food->fresh()->quantity,
                'user_id' => $request->user()->id,
                'note' => $validated['note'] ?? null,
            ]);
        });

        return redirect()
            ->route('inventory.index')
            ->with('success', 'Inventory transaction recorded successfully.');
    }
}
