@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center content-header">
    <div>
        <span class="badge rounded-pill text-bg-success mb-2">Recurring revenue</span>
        <h2 class="mb-1">Meal Plans</h2>
        <p class="text-muted mb-0">Bulk meal plans customers can subscribe to instead of paying per order.</p>
    </div>
    <a href="{{ route('meal-plans.create') }}" class="btn btn-gradient shadow-sm">
        <i class="bi bi-plus-circle me-2"></i>Add Meal Plan
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
@endif

<div class="content-card">
    <div class="card-body">
        @if($mealPlans->isEmpty())
            <div class="empty-state">
                <i class="bi bi-calendar2-week fs-1 text-success"></i>
                <h5 class="mt-3 mb-1">No meal plans yet</h5>
                <p class="text-muted mb-0">Create a plan to offer recurring bulk meals.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Meal Credits</th>
                            <th>Duration</th>
                            <th>Subscribers</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mealPlans as $plan)
                            <tr>
                                <td><strong>{{ $plan->name }}</strong></td>
                                <td>TZS {{ number_format($plan->price, 2) }}</td>
                                <td>{{ $plan->meal_credits }} meals</td>
                                <td>{{ $plan->duration_days }} days</td>
                                <td>{{ $plan->subscriptions_count }}</td>
                                <td>
                                    @if($plan->active)
                                        <span class="badge rounded-pill text-bg-success">Active</span>
                                    @else
                                        <span class="badge rounded-pill text-bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    @if($plan->active)
                                        <form action="{{ route('meal-plans.destroy', $plan) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('Deactivate this meal plan?');">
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
