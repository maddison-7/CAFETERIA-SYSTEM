@extends('layouts.admin')

@section('content')

<div class="content-header mb-4">
    <span class="badge rounded-pill text-bg-dark mb-2">Platform owner</span>
    <h2 class="mb-1">Tenant Billing</h2>
    <p class="text-muted mb-0">Manage every cafeteria's plan and subscription status.</p>
</div>

@if(session('success'))
    <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
@endif

<div class="content-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Cafeteria</th>
                        <th>Slug</th>
                        <th>Users</th>
                        <th>Plan / Status</th>
                        <th>Change</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tenants as $tenant)
                        <tr>
                            <td><strong>{{ $tenant->name }}</strong></td>
                            <td><code>{{ $tenant->slug }}</code></td>
                            <td>{{ $tenant->users_count }}</td>
                            <td>
                                <span class="badge rounded-pill text-bg-light border">{{ ucfirst($tenant->plan) }}</span>
                                @php
                                    $statusColors = ['active' => 'success', 'trialing' => 'info', 'past_due' => 'warning', 'suspended' => 'danger'];
                                @endphp
                                <span class="badge rounded-pill text-bg-{{ $statusColors[$tenant->subscription_status] ?? 'light' }}">{{ ucfirst($tenant->subscription_status) }}</span>
                            </td>
                            <td>
                                <form action="{{ route('billing.update', $tenant) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="plan" class="form-control form-control-sm" style="max-width:130px;">
                                        @foreach(['free','standard','premium'] as $plan)
                                            <option value="{{ $plan }}" @selected($tenant->plan === $plan)>{{ ucfirst($plan) }}</option>
                                        @endforeach
                                    </select>
                                    <select name="subscription_status" class="form-control form-control-sm" style="max-width:150px;">
                                        @foreach(['active','trialing','past_due','suspended'] as $status)
                                            <option value="{{ $status }}" @selected($tenant->subscription_status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-gradient btn-sm">Save</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
