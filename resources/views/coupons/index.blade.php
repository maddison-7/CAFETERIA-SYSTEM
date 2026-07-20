@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center content-header">
    <div>
        <span class="badge rounded-pill text-bg-success mb-2">Promotions</span>
        <h2 class="mb-1">Coupons</h2>
        <p class="text-muted mb-0">Discount codes customers can redeem at checkout.</p>
    </div>
    <a href="{{ route('coupons.create') }}" class="btn btn-gradient shadow-sm">
        <i class="bi bi-plus-circle me-2"></i>Add Coupon
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
@endif

<div class="content-card">
    <div class="card-body">
        @if($coupons->isEmpty())
            <div class="empty-state">
                <i class="bi bi-ticket-perforated fs-1 text-success"></i>
                <h5 class="mt-3 mb-1">No coupons yet</h5>
                <p class="text-muted mb-0">Create a coupon code to run a promotion.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Discount</th>
                            <th>Uses</th>
                            <th>Expires</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($coupons as $coupon)
                            <tr>
                                <td><code>{{ $coupon->code }}</code></td>
                                <td>{{ $coupon->type === 'percentage' ? $coupon->value.'%' : 'TZS '.number_format($coupon->value, 2) }}</td>
                                <td>{{ $coupon->used_count }}{{ $coupon->max_uses ? ' / '.$coupon->max_uses : '' }}</td>
                                <td>{{ $coupon->expires_at?->format('Y-m-d') ?? '—' }}</td>
                                <td>
                                    @if($coupon->active)
                                        <span class="badge rounded-pill text-bg-success">Active</span>
                                    @else
                                        <span class="badge rounded-pill text-bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    @if($coupon->active)
                                        <form action="{{ route('coupons.destroy', $coupon) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('Deactivate this coupon?');">
                                                Deactivate
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@endsection
