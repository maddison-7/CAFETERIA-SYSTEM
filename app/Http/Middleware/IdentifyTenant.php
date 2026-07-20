<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdentifyTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->tenant_id) {
            $tenant = Tenant::find($user->tenant_id);

            if ($tenant) {
                app()->instance('currentTenant', $tenant);

                if ($tenant->subscription_status === 'suspended') {
                    abort(403, "Your cafeteria's subscription is currently inactive. Please contact support.");
                }
            }
        }

        return $next($request);
    }
}
