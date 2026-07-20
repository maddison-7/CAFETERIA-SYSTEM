@extends('layouts.admin')

@section('content')

<div class="content-header mb-4">
    <span class="badge rounded-pill text-bg-warning mb-2">New promotion</span>
    <h2 class="mb-1">Add Coupon</h2>
    <p class="text-muted mb-0">Create a discount code for customers to use at checkout.</p>
</div>

<div class="row justify-content-center g-4">
    <div class="col-lg-8">
        <div class="content-card">
            <div class="card-body">
                <form action="{{ route('coupons.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Code</label>
                        <input type="text" name="code" value="{{ old('code') }}" class="form-control text-uppercase @error('code') is-invalid @enderror" placeholder="e.g. SAVE10">
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Discount Type</label>
                        <select name="type" class="form-control @error('type') is-invalid @enderror">
                            <option value="percentage" @selected(old('type') === 'percentage')>Percentage off</option>
                            <option value="fixed" @selected(old('type') === 'fixed')>Fixed amount off</option>
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Value</label>
                        <input type="number" step="0.01" name="value" value="{{ old('value') }}" class="form-control @error('value') is-invalid @enderror" placeholder="e.g. 10 for 10% or 5000 for TZS 5,000">
                        @error('value')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Max Uses (optional)</label>
                        <input type="number" name="max_uses" value="{{ old('max_uses') }}" class="form-control @error('max_uses') is-invalid @enderror">
                        @error('max_uses')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Expires (optional)</label>
                        <input type="date" name="expires_at" value="{{ old('expires_at') }}" class="form-control @error('expires_at') is-invalid @enderror">
                        @error('expires_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-gradient">
                        <i class="bi bi-check2-circle me-2"></i>Save Coupon
                    </button>
                    <a href="{{ route('coupons.index') }}" class="btn btn-outline-dark ms-2 rounded-3">Back</a>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
