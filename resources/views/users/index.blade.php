@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center content-header">
    <div>
        <span class="badge rounded-pill text-bg-dark mb-2">User roles</span>
        <h2 class="mb-1">User Management</h2>
        <p class="text-muted mb-0">Manage cafeteria users and their system responsibilities.</p>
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
            <div style="min-height:210px;background:url('https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=900&q=80') center/cover;"></div>
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <h4 class="fw-bold mb-2">Assign responsibilities clearly</h4>
                <p class="text-muted mb-0">Customers place orders, cashiers confirm payments, storekeepers manage stock, and managers review reports.</p>
            </div>
        </div>
    </div>
</div>

<div class="content-card">
    <div class="card-body">
        @if($users->isEmpty())
            <div class="empty-state">
                <i class="bi bi-people fs-1 text-dark"></i>
                <h5 class="mt-3 mb-1">No users found</h5>
                <p class="text-muted mb-0">Registered users will appear here.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Current Role</th>
                            <th>Change Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td><strong>{{ $user->name }}</strong></td>
                                <td>{{ $user->email }}</td>
                                <td><span class="badge rounded-pill text-bg-light border">{{ ucfirst($user->roles->first()?->name ?? 'none') }}</span></td>
                                <td>
                                    <form action="{{ route('users.role.update', $user) }}" method="POST" class="d-flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="form-control" style="max-width:220px;">
                                            @foreach($roles as $role)
                                                <option value="{{ $role }}" @selected($user->hasRole($role))>{{ ucfirst($role) }}</option>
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
        @endif
    </div>
</div>

@endsection
