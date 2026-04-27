<?php

namespace Modules\TenantManagement\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Stancl\Tenancy\Events\TenantUpdated;

class SyncTenantSuperAdminCredentials
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    public function handle(TenantUpdated $event): void
    {
        $tenant = $event->tenant;
        $credentials = Cache::pull("tenant:credentials-sync:{$tenant->id}");

        if (! $credentials) {
            return;
        }

        tenancy()->initialize($tenant);

        try {
            $user = User::where('email', $credentials['old_email'])->first();

            if (! $user) {
                return;
            }

            $changed = false;

            if ($credentials['new_email'] !== $credentials['old_email']) {
                $user->email = $credentials['new_email'];
                $changed = true;
            }

            if (! empty($credentials['password'])) {
                $user->password = Hash::make($credentials['password']);
                $changed = true;
            }

            if ($changed) {
                $user->save();
            }
        } finally {
            tenancy()->end();
        }
    }
}
