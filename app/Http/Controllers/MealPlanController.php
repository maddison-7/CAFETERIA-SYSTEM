<?php

namespace App\Http\Controllers;

use App\Models\MealPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MealPlanController extends Controller
{
    public function index(): View
    {
        $this->authorize('meal_plans.manage');

        $mealPlans = MealPlan::withCount('subscriptions')->latest()->get();

        return view('meal-plans.index', compact('mealPlans'));
    }

    public function create(): View
    {
        $this->authorize('meal_plans.manage');

        return view('meal-plans.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('meal_plans.manage');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'meal_credits' => ['required', 'integer', 'min:1'],
            'duration_days' => ['required', 'integer', 'min:1'],
        ]);

        MealPlan::create($validated);

        return redirect()->route('meal-plans.index')->with('success', 'Meal plan created successfully.');
    }

    public function destroy(MealPlan $mealPlan): RedirectResponse
    {
        $this->authorize('meal_plans.manage');

        $mealPlan->update(['active' => false]);

        return redirect()->route('meal-plans.index')->with('success', 'Meal plan deactivated.');
    }
}
