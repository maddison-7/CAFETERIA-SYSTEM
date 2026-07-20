<div class="col-md-6" x-data="{ qty: 1 }">
    <div class="border rounded-3 p-3 h-100 bg-white">
        <div class="d-flex align-items-start justify-content-between gap-3">
            <div>
                <h6 class="fw-bold mb-1">{{ $food->food_name }}</h6>
                @if($food->category)
                    <span class="badge rounded-pill text-bg-light border mb-2">{{ $food->category->name }}</span>
                @endif
                <p class="text-muted small mb-2">{{ $food->quantity }} available</p>
                <span class="badge rounded-pill text-bg-warning">TZS {{ number_format($food->price, 2) }}</span>
            </div>
            @if($food->image_path)
                <img src="{{ asset('storage/'.$food->image_path) }}" alt="{{ $food->food_name }}" class="rounded-3" style="width:52px;height:52px;object-fit:cover;">
            @else
                <span class="avatar-chip"><i class="bi bi-basket2"></i></span>
            @endif
        </div>

        <div class="d-flex gap-2 mt-3">
            <input type="number" x-model.number="qty" min="1" max="{{ $food->quantity }}" class="form-control" aria-label="Quantity">
            <button type="button" class="btn btn-gradient"
                @click="add('{{ $food->id }}', @js($food->food_name), {{ $food->price }}, {{ $food->quantity }}, qty)">
                <i class="bi bi-cart-plus"></i>
            </button>
        </div>
    </div>
</div>
