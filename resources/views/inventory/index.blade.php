@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center content-header">
    <div>
        <span class="badge rounded-pill text-bg-success mb-2">Stock watch</span>
        <h2 class="mb-1">Inventory</h2>
        <p class="text-muted mb-0">Full stock movement history for all food items.</p>
    </div>
    @can('inventory.manage')
    <a href="{{ route('inventory.create') }}" class="btn btn-gradient shadow-sm">
        <i class="bi bi-plus-circle me-2"></i>Record Transaction
    </a>
    @endcan
</div>

@if(session('success'))
    <div class="alert alert-success shadow-sm">
        {{ session('success') }}
    </div>
@endif

<div class="content-card overflow-hidden mb-4">
    <div class="row g-0 align-items-center">
        <div class="col-md-4">
            <div style="min-height:210px;background:url('https://images.unsplash.com/photo-1589923188900-85dae523342b?auto=format&fit=crop&w=900&q=80') center/cover;"></div>
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <h4 class="fw-bold mb-2">Know what is ready before the rush</h4>
                <p class="text-muted mb-0">Every restock, sale, adjustment, and waste entry is logged here so stock levels can never silently drift.</p>
            </div>
        </div>
    </div>
</div>

<div class="content-card">
    <div class="card-body">
        @if($inventory->isEmpty())
            <div class="empty-state">
                <i class="bi bi-box-seam fs-1 text-success"></i>
                <h5 class="mt-3 mb-1">No stock transactions yet</h5>
                <p class="text-muted mb-0">Transactions will appear here once stock is recorded.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Food Item</th>
                        <th>Type</th>
                        <th>Change</th>
                        <th>Resulting Qty</th>
                        <th>By</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($inventory as $item)
                        <tr>
                            <td>{{ $item->created_at?->format('Y-m-d H:i') }}</td>
                            <td><strong>{{ $item->foodItem?->food_name ?? 'Food #'.$item->food_item_id }}</strong></td>
                            <td>
                                @php
                                    $typeColors = ['restock' => 'success', 'sale' => 'primary', 'adjustment' => 'secondary', 'waste' => 'danger'];
                                @endphp
                                <span class="badge rounded-pill text-bg-{{ $typeColors[$item->type] ?? 'light' }}">{{ ucfirst($item->type) }}</span>
                            </td>
                            <td class="{{ $item->quantity_change >= 0 ? 'text-success' : 'text-danger' }} fw-bold">
                                {{ $item->quantity_change >= 0 ? '+' : '' }}{{ $item->quantity_change }}
                            </td>
                            <td><span class="badge rounded-pill text-bg-light border">{{ $item->quantity_after }} units</span></td>
                            <td>{{ $item->user?->name ?? 'System' }}</td>
                            <td class="text-muted small">{{ $item->note }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        @endif
    </div>
</div>

@endsection
