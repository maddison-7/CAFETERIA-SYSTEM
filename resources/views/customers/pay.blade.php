@extends('layouts.admin')

@section('content')

<div class="content-card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Pay for Order #{{ $order->id }}</h4>
                <p class="text-muted mb-0">Total Amount: TZS {{ number_format($order->total_amount, 2) }}</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i> Back
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('customer.orders.pay.mobile-money', $order) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="mobile_money_provider" class="form-label">Mobile Money Provider</label>
                <select name="mobile_money_provider" id="mobile_money_provider" class="form-select" required>
                    <option value="">Select provider</option>
                    <option value="M-Pesa">M-Pesa</option>
                    <option value="Tigo Pesa">Tigo Pesa</option>
                    <option value="Airtel Money">Airtel Money</option>
                    <option value="Halo Pesa">Halo Pesa</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="mobile_money_number" class="form-label">Mobile Number</label>
                <input type="tel" name="mobile_money_number" id="mobile_money_number"
                       class="form-control" placeholder="07XXXXXXXXX" required>
            </div>

            <div class="mb-3">
                <label for="amount" class="form-label">Amount (TZS)</label>
                <input type="number" name="amount" id="amount" class="form-control"
                       value="{{ $order->total_amount }}" min="1" step="0.01" required>
            </div>

            <button type="submit" class="btn btn-gradient w-100">
                <i class="bi bi-phone me-2"></i> Pay with Mobile Money
            </button>
        </form>
    </div>
</div>

@endsection