@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center content-header">
    <div>
        <span class="badge rounded-pill text-bg-success mb-2">Menu catalog</span>
        <h2 class="mb-1">Food Management</h2>
        <p class="text-muted mb-0">Add, edit, or remove cafeteria menu items.</p>
    </div>
    <a href="{{ route('foods.create') }}" class="btn btn-gradient shadow-sm">
        <i class="bi bi-plus-circle me-2"></i>
        Add Food
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success shadow-sm">
        {{ session('success') }}
    </div>
@endif

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="content-card overflow-hidden">
            <div class="row g-0 align-items-center">
                <div class="col-md-5">
                    <div class="h-100" style="min-height:220px;background:url('https://images.unsplash.com/photo-1543353071-10c8ba85a904?auto=format&fit=crop&w=900&q=80') center/cover;"></div>
                </div>
                <div class="col-md-7">
                    <div class="card-body">
                        <h4 class="fw-bold mb-2">Keep the menu fresh</h4>
                        <p class="text-muted mb-0">Update prices, quantities, and popular meals so the cafeteria counter always knows what is ready.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content-card">
    <div class="card-body">
        @if($foods->isEmpty())
            <div class="empty-state">
                <i class="bi bi-cup-hot fs-1 text-success"></i>
                <h5 class="mt-3 mb-1">No food items yet</h5>
                <p class="text-muted mb-0">Add the first menu item to start building your cafeteria catalog.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Food Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($foods as $food)
                        <tr>
                            <td>{{ $food->id }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($food->image_path)
                                        <img src="{{ asset('storage/'.$food->image_path) }}" alt="{{ $food->food_name }}" class="rounded-3" style="width:34px;height:34px;object-fit:cover;">
                                    @else
                                        <span class="avatar-chip" style="width:34px;height:34px;font-size:.8rem;"><i class="bi bi-cup-hot"></i></span>
                                    @endif
                                    <strong>{{ $food->food_name }}</strong>
                                </div>
                            </td>
                            <td>{{ $food->category?->name ?? '—' }}</td>
                            <td>TZS {{ number_format($food->price, 2) }}</td>
                            <td>
                                <span class="badge rounded-pill text-bg-light border">{{ $food->quantity }} in stock</span>
                                @if($food->quantity <= $food->low_stock_threshold)
                                    <span class="badge rounded-pill text-bg-warning">Low</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('foods.edit', $food) }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>

                                <form action="{{ route('foods.destroy', $food) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('Delete this food item?');">
                                        <i class="bi bi-trash me-1"></i>Delete
                                    </button>
                                </form>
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
