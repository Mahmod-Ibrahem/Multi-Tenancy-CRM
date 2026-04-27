<?php

namespace Modules\TenantManagement\Console;

use App\Models\Tenant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class DeactivateExpiredTenantsCommand extends Command
{
    protected $signature = 'tenants:deactivate-expired';

    protected $description = 'Mark tenants whose active_until has passed as inactive (idempotent).';

    public function handle(): int
    {
        $count = 0;

        Tenant::query()
            ->where('is_active', true)
            ->whereNotNull('active_until')
            ->where('active_until', '<', now())
            ->chunkById(200, function ($tenants) use (&$count) {
                foreach ($tenants as $tenant) {
                    $tenant->is_active = false;
                    $tenant->save();
                    $count++;
                }
            });

        $message = "Deactivated {$count} expired tenant(s).";
        $this->info($message);
        Log::info('[tenants:deactivate-expired] '.$message);

        return self::SUCCESS;
    }
}
