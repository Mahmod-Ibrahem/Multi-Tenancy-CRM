<?php

namespace Modules\TenantManagement\Jobs;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class SeedTenantSuperAdmin implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Tenant $tenant) {}

    public function handle(): void
    {
        $password = Cache::pull("tenant:super-admin-password:{$this->tenant->id}");

        if (! $password) {
            // Provisioning hand-off missing — bail rather than create an unknown-credential super-admin.
            throw new \RuntimeException(
                "Missing super-admin password for tenant {$this->tenant->id}. ".
                'Cache key may have expired or controller did not set it.'
            );
        }

        tenancy()->initialize($this->tenant);

        try {
            app(PermissionRegistrar::class)->forgetCachedPermissions();

            $role = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);

            // Enforce one-super-admin-per-tenant.
            if (User::role('super-admin')->exists()) {
                return;
            }

            $user = User::firstOrCreate(
                ['email' => $this->tenant->email],
                [
                    'name'     => $this->tenant->name,
                    'password' => Hash::make($password),
                ]
            );

            $user->assignRole($role);
        } finally {
            tenancy()->end();
        }
    }
}
