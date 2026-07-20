@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center content-header">
    <div>
        <span class="badge rounded-pill text-bg-warning mb-2">Sales insight</span>
        <h2 class="mb-1">Sales Report</h2>
        <p class="text-muted mb-0">View recent sales and order performance.</p>
    </div>
</div>

<div class="content-card overflow-hidden mb-4">
    <div class="row g-0 align-items-center">
        <div class="col-md-4">
            <div style="min-height:210px;background:url('https://images.unsplash.com/photo-1556745757-8d76bdb6984b?auto=format&fit=crop&w=900&q=80') center/cover;"></div>
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <h4 class="fw-bold mb-2">Understand the day in numbers</h4>
                <p class="text-muted mb-0">Review order totals, status, and sales timing from a clean reporting surface.</p>
            </div>
        </div>
    </div>
</div>

<div class="content-card">
    <div class="card-body">
        @if($orders->isEmpty())
            <div class="empty-state">
                <i class="bi bi-bar-chart-line fs-1 text-warning"></i>
                <h5 class="mt-3 mb-1">No sales data yet</h5>
                <p class="text-muted mb-0">Sales records will appear when orders are completed.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User ID</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->user_id }}</td>
                            <td>TZS {{ number_format($order->total_amount, 2) }}</td>
                            <td><span class="badge rounded-pill text-bg-success">{{ ucfirst($order->status) }}</span></td>
                            <td>{{ $order->created_at?->format('Y-m-d') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        @endif
    </div>
</div>

@endsection
