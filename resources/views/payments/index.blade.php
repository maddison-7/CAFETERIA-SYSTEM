@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center content-header">
    <div>
        <span class="badge rounded-pill text-bg-success mb-2">Payment records</span>
        <h2 class="mb-1">Payments</h2>
        <p class="text-muted mb-0">Confirmed order payments recorded by the cashier.</p>
    </div>
</div>

<div class="content-card overflow-hidden mb-4">
    <div class="row g-0 align-items-center">
        <div class="col-md-4">
            <div style="min-height:210px;background:url('https://images.unsplash.com/photo-1556741533-6e6a62bd8b49?auto=format&fit=crop&w=900&q=80') center/cover;"></div>
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <h4 class="fw-bold mb-2">Payment before food collection</h4>
                <p class="text-muted mb-0">Every confirmed order creates a payment record, supporting accurate sales and receipt tracking.</p>
            </div>
        </div>
    </div>
</div>

<div class="content-card">
    <div class="card-body">
        @if($payments->isEmpty())
            <div class="empty-state">
                <i class="bi bi-credit-card fs-1 text-success"></i>
                <h5 class="mt-3 mb-1">No payments recorded</h5>
                <p class="text-muted mb-0">Payments will appear after staff confirm customer orders.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                            <tr>
                                <td>{{ $payment->id }}</td>
                                <td>#{{ $payment->order_id }}</td>
                                <td>
                                    <strong>{{ $payment->order?->user?->name ?? 'Customer' }}</strong>
                                    <div class="text-muted small">{{ $payment->order?->user?->email }}</div>
                                </td>
                                <td>TZS {{ number_format($payment->amount, 2) }}</td>
                                <td><span class="badge rounded-pill text-bg-light border">{{ $payment->payment_method }}</span></td>
                                <td>{{ $payment->created_at?->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@endsection
