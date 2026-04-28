<?php

namespace Modules\TenantManagement\Jobs;

use App\Models\Tenant;
use App\Models\User;
use Modules\RBAC\Database\Seeders\RBACSeeder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Role;

class SeedTenantSuperAdmin implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Tenant $tenant) {}

    public function handle(): void
    {
        $password = Cache::pull("tenant:super-admin-password:{$this->tenant->id}");

        if (! $password) {
            throw new \RuntimeException(
                "Missing super-admin password for tenant {$this->tenant->id}. " .
                'Cache key may have expired or controller did not set it.'
            );
        }

        tenancy()->initialize($this->tenant);

        try {
            (new RBACSeeder())->run();

            $role = Role::where('name', 'Super Admin')->where('guard_name', 'web')->first();

            // Enforce one-super-admin-per-tenant.
            if (User::role('Super Admin')->exists()) {
                return;
            }

            $user = User::firstOrCreate(
                ['email' => $this->tenant->email],
                [
                    'name'     => $this->tenant->name,
                    'password' => $password,
                ]
            );

            $user->assignRole($role);
        } finally {
            tenancy()->end();
        }
    }
}
