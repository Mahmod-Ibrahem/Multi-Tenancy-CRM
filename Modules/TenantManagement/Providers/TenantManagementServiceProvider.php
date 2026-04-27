<?php

namespace Modules\TenantManagement\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\TenantManagement\Console\DeactivateExpiredTenantsCommand;

class TenantManagementServiceProvider extends ServiceProvider
{
    protected string $name = 'TenantManagement';

    protected string $nameLower = 'tenantmanagement';

    public function boot(): void
    {
        $this->registerConfig();

        if ($this->app->runningInConsole()) {
            $this->commands([
                DeactivateExpiredTenantsCommand::class,
            ]);
        }
    }

    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
    }

    protected function registerConfig(): void
    {
        $this->publishes([
            module_path($this->name, 'config/config.php') => config_path($this->nameLower . '.php'),
        ], 'config');

        $this->mergeConfigFrom(
            module_path($this->name, 'config/config.php'),
            $this->nameLower
        );
    }

    public function provides(): array
    {
        return [];
    }
}
