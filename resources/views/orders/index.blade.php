@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center content-header">
    <div>
        <span class="badge rounded-pill text-bg-danger mb-2">Service flow</span>
        <h2 class="mb-1">Orders</h2>
        <p class="text-muted mb-0">Recent and historical order details.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success shadow-sm">
        {{ session('success') }}
    </div>
@endif

<div class="content-card overflow-hidden mb-4">
    <div class="row g-0 align-items-center">
        <div class="col-md-4">
            <div style="min-height:210px;background:url('https://images.unsplash.com/photo-1551218808-94e220e084d2?auto=format&fit=crop&w=900&q=80') center/cover;"></div>
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <h4 class="fw-bold mb-2">Track every plate from request to payment</h4>
                <p class="text-muted mb-0">Use this view to follow order value, customer activity, and status changes throughout the day.</p>
            </div>
        </div>
    </div>
</div>

<div class="content-card">
    <div class="card-body">
        @if($orders->isEmpty())
            <div class="empty-state">
                <i class="bi bi-cart-check fs-1 text-danger"></i>
                <h5 class="mt-3 mb-1">No orders yet</h5>
                <p class="text-muted mb-0">Orders will appear here when cafeteria service begins.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>
                                <strong>{{ $order->user?->name ?? 'User #'.$order->user_id }}</strong>
                                <div class="text-muted small">{{ $order->user?->email }}</div>
                            </td>
                            <td>TZS {{ number_format($order->total_amount, 2) }}</td>
                            <td>
                                @if(strtolower($order->status) === 'confirmed')
                                    <span class="badge rounded-pill text-bg-success">Confirmed</span>
                                @else
                                    <span class="badge rounded-pill text-bg-warning">{{ ucfirst($order->status) }}</span>
                                @endif
                            </td>
                            <td>{{ $order->created_at?->format('Y-m-d') }}</td>
                            <td>
                                @if(strtolower($order->status) === 'confirmed')
                                    <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3" disabled>
                                        <i class="bi bi-check2-circle me-1"></i>Confirmed
                                    </button>
                                @else
                                    <form action="{{ route('orders.confirm', $order) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-gradient btn-sm">
                                            <i class="bi bi-check2-circle me-1"></i>Confirm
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
