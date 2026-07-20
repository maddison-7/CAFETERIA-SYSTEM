<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CouponController extends Controller
{
    public function index(): View
    {
        $this->authorize('coupons.manage');

        $coupons = Coupon::latest()->get();

        return view('coupons.index', compact('coupons'));
    }

    public function create(): View
    {
        $this->authorize('coupons.manage');

        return view('coupons.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('coupons.manage');

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'alpha_dash'],
            'type' => ['required', 'in:percentage,fixed'],
            'value' => ['required', 'numeric', 'min:0.01'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $validated['code'] = strtoupper($validated['code']);

        Coupon::create($validated);

        return redirect()->route('coupons.index')->with('success', 'Coupon created successfully.');
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        $this->authorize('coupons.manage');

        $coupon->update(['active' => false]);

        return redirect()->route('coupons.index')->with('success', 'Coupon deactivated.');
    }
}
