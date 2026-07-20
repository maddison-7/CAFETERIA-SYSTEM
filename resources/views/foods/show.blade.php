@extends('layouts.admin')

@section('content')

<div class="content-header mb-4">
    <span class="badge rounded-pill text-bg-warning mb-2">Food item</span>
    <h2 class="mb-1">{{ $food->food_name }}</h2>
    <p class="text-muted mb-0">Food item details and current stock.</p>
</div>

<div class="content-card overflow-hidden">
    <div class="row g-0">
        <div class="col-md-5">
            <div style="min-height:320px;background:url('{{ $food->image_path ? asset('storage/'.$food->image_path) : 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=900&q=80' }}') center/cover;"></div>
        </div>
        <div class="col-md-7">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <span class="text-muted small">ID</span>
                        <h5 class="fw-bold">{{ $food->id }}</h5>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted small">Category</span>
                        <h5 class="fw-bold">{{ $food->category?->name ?? 'Uncategorized' }}</h5>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted small">Price</span>
                        <h5 class="fw-bold">TZS {{ number_format($food->price, 2) }}</h5>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted small">Quantity</span>
                        <h5 class="fw-bold">{{ $food->quantity }}</h5>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted small">Status</span>
                        <h5 class="fw-bold text-success">Available</h5>
                    </div>
                </div>

                @if($food->description)
                    <p class="text-muted mt-3 mb-0">{{ $food->description }}</p>
                @endif

                <a href="{{ route('foods.index') }}" class="btn btn-gradient mt-4">
                    <i class="bi bi-arrow-left me-2"></i>Back to list
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
