@extends('layouts.admin')

@section('content')

<div class="content-header mb-4">
    <span class="badge rounded-pill text-bg-warning mb-2">New meal plan</span>
    <h2 class="mb-1">Add Meal Plan</h2>
    <p class="text-muted mb-0">Offer customers a bulk meal package instead of per-order charging.</p>
</div>

<div class="row justify-content-center g-4">
    <div class="col-lg-8">
        <div class="content-card">
            <div class="card-body">
                <form action="{{ route('meal-plans.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Plan Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Monthly Lunch Plan">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price') }}" class="form-control @error('price') is-invalid @enderror">
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Meal Credits</label>
                        <input type="number" name="meal_credits" value="{{ old('meal_credits') }}" class="form-control @error('meal_credits') is-invalid @enderror" placeholder="e.g. 20">
                        <div class="form-text">Number of meals included per subscription period.</div>
                        @error('meal_credits')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Duration (days)</label>
                        <input type="number" name="duration_days" value="{{ old('duration_days', 30) }}" class="form-control @error('duration_days') is-invalid @enderror">
                        @error('duration_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-gradient">
                        <i class="bi bi-check2-circle me-2"></i>Save Meal Plan
                    </button>
                    <a href="{{ route('meal-plans.index') }}" class="btn btn-outline-dark ms-2 rounded-3">Back</a>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
