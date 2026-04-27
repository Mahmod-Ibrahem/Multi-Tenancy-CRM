<?php

namespace Modules\TenantManagement\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EnsureTenantIsActive
{
    public function handle(Request $request, Closure $next)
    {
        /** @var Tenant|null $tenant */
        $tenant = tenant();

        if (! $tenant instanceof Tenant) {
            abort(404);
        }

        if ($tenant->isUsable()) {
            return $next($request);
        }

        $reason = $tenant->isExpired() ? 'expired' : 'inactive';

        return Inertia::render('Suspended', [
            'reason' => $reason,
            'tenant' => [
                'id'           => $tenant->id,
                'name'         => $tenant->name,
                'email'        => $tenant->email,
                'active_until' => optional($tenant->active_until)->toIso8601String(),
            ],
        ])->toResponse($request)->setStatusCode(403);
    }
}
