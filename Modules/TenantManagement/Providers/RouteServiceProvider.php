<?php

namespace Modules\TenantManagement\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    protected string $name = 'TenantManagement';

    public function boot(): void
    {
        parent::boot();
    }

    public function map(): void
    {
        $this->mapLandlordRoutes();
    }

    protected function mapLandlordRoutes(): void
    {
        foreach (config('tenancy.central_domains') as $domain) {
            Route::domain($domain)
                ->middleware('web')
                ->group(module_path($this->name, '/routes/web.php'));
        }
    }
}
