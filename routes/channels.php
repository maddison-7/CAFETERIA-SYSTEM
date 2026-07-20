<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('tenant.{tenantId}.orders', function (User $user, int $tenantId) {
    return (int) $user->tenant_id === $tenantId;
});

Broadcast::channel('tenant.{tenantId}.stock', function (User $user, int $tenantId) {
    return (int) $user->tenant_id === $tenantId
        && $user->hasAnyRole(['cashier', 'storekeeper', 'manager', 'administrator']);
});
