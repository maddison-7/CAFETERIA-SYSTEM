@extends('layouts.admin')

@section('content')

<div class="content-header mb-4">
    <span class="badge rounded-pill text-bg-success mb-2">New stock transaction</span>
    <h2 class="mb-1">Record Inventory Transaction</h2>
    <p class="text-muted mb-0">Log a restock, adjustment, or waste entry for a food item.</p>
</div>

<div class="row justify-content-center g-4">
    <div class="col-lg-4">
        <div class="content-card overflow-hidden h-100">
            <div style="min-height:100%;background:url('https://images.unsplash.com/photo-1589923188900-85dae523342b?auto=format&fit=crop&w=900&q=80') center/cover;"></div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="content-card">
            <div class="card-body">
                <form action="{{ route('inventory.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Food Item</label>
                        <select name="food_item_id" class="form-control @error('food_item_id') is-invalid @enderror">
                            <option value="">Select food item</option>
                            @foreach($foods as $food)
                                <option value="{{ $food->id }}" @selected(old('food_item_id') == $food->id)>{{ $food->food_name }} ({{ $food->quantity }} in stock)</option>
                            @endforeach
                        </select>
                        @error('food_item_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Transaction Type</label>
                        <select name="type" class="form-control @error('type') is-invalid @enderror">
                            <option value="restock" @selected(old('type') === 'restock')>Restock (add stock)</option>
                            <option value="adjustment" @selected(old('type') === 'adjustment')>Adjustment (correction, +/-)</option>
                            <option value="waste" @selected(old('type') === 'waste')>Waste (spoiled/discarded)</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Quantity Change</label>
                        <input type="number" name="quantity_change" value="{{ old('quantity_change') }}" class="form-control @error('quantity_change') is-invalid @enderror" placeholder="e.g. 50 for restock, -5 for adjustment">
                        <div class="form-text">For restock/waste, enter a positive number. For adjustments, use a negative number to reduce stock.</div>
                        @error('quantity_change')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Note (optional)</label>
                        <input type="text" name="note" value="{{ old('note') }}" class="form-control @error('note') is-invalid @enderror" maxlength="255">
                        @error('note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-gradient">
                        <i class="bi bi-check2-circle me-2"></i>Save Transaction
                    </button>
                    <a href="{{ route('inventory.index') }}" class="btn btn-outline-dark ms-2 rounded-3">Back</a>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
