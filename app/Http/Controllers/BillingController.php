<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function index(): View
    {
        $this->authorize('platform.manage');

        $tenants = Tenant::withCount('users')->orderBy('name')->get();

        return view('billing.index', compact('tenants'));
    }

    public function update(Request $request, Tenant $tenant): RedirectResponse
    {
        $this->authorize('platform.manage');

        $validated = $request->validate([
            'plan' => ['required', 'in:free,standard,premium'],
            'subscription_status' => ['required', 'in:active,trialing,past_due,suspended'],
        ]);

        $tenant->update($validated);

        return redirect()->route('billing.index')->with('success', $tenant->name.' updated successfully.');
    }
}
