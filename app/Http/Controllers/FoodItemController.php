<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\FoodItem;
use App\Services\PlanLimits;
use Illuminate\Http\Request;

class FoodItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', FoodItem::class);

        $foods = FoodItem::with('category')->get();

        return view('foods.index', compact('foods'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', FoodItem::class);

        $categories = Category::orderBy('name')->get();

        return view('foods.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', FoodItem::class);

        if (app()->bound('currentTenant') && app('currentTenant')) {
            PlanLimits::assertWithinLimit(app('currentTenant'), 'food_items');
        }

        $validated = $request->validate([
            'food_name' => 'required',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('food-items', 'public');
        }
        unset($validated['image']);

        FoodItem::create($validated);

        return redirect()->route('foods.index')
            ->with('success', 'Food item added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(FoodItem $food)
    {
        $this->authorize('view', $food);

        return view('foods.show', compact('food'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FoodItem $food)
    {
        $this->authorize('update', $food);

        $categories = Category::orderBy('name')->get();

        return view('foods.edit', compact('food', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FoodItem $food)
    {
        $this->authorize('update', $food);

        $validated = $request->validate([
            'food_name' => 'required',
            'price' => 'required|numeric',
            'quantity' => 'required|integer',
            'category_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('food-items', 'public');
        }
        unset($validated['image']);

        $food->update($validated);

        return redirect()->route('foods.index')
            ->with('success', 'Food item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FoodItem $food)
    {
        $this->authorize('delete', $food);

        $food->delete();

        return redirect()->route('foods.index')
            ->with('success', 'Food item deleted successfully.');
    }
}
