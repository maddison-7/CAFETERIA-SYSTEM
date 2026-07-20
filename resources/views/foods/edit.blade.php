@extends('layouts.admin')

@section('content')

<div class="content-header mb-4">
    <div>
        <span class="badge rounded-pill text-bg-success mb-2">Menu update</span>
        <h2 class="mb-1">Edit Food Item</h2>
        <p class="text-muted mb-0">Update the item details and pricing.</p>
    </div>
</div>

<div class="row justify-content-center g-4">
    <div class="col-lg-4">
        <div class="content-card overflow-hidden h-100">
            <div style="min-height:100%;background:url('https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=900&q=80') center/cover;"></div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="content-card">
            <div class="card-body">
                <form action="{{ route('foods.update', $food) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Food Name</label>
                        <input type="text" name="food_name" value="{{ old('food_name', $food->food_name) }}" class="form-control @error('food_name') is-invalid @enderror">
                        @error('food_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                            <option value="">Uncategorized</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $food->category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Photo</label>
                        @if($food->image_path)
                            <div class="mb-2"><img src="{{ asset('storage/'.$food->image_path) }}" alt="{{ $food->food_name }}" style="width:80px;height:80px;object-fit:cover;" class="rounded-3"></div>
                        @endif
                        <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $food->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $food->price) }}" class="form-control @error('price') is-invalid @enderror">
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" value="{{ old('quantity', $food->quantity) }}" class="form-control @error('quantity') is-invalid @enderror">
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Low Stock Threshold</label>
                        <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', $food->low_stock_threshold) }}" class="form-control @error('low_stock_threshold') is-invalid @enderror">
                        @error('low_stock_threshold')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-gradient">
                        <i class="bi bi-save me-2"></i>Update Food
                    </button>
                    <a href="{{ route('foods.index') }}" class="btn btn-outline-dark ms-2 rounded-3">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
