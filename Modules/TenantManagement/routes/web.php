<?php

use Illuminate\Support\Facades\Route;
use Modules\TenantManagement\Http\Controllers\Auth\AdminLoginController;
use Modules\TenantManagement\Http\Controllers\TenantController;

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->prefix('admin')->name('admin.')->group(function () {

        // Guest-only auth routes (no register — by design)
        Route::middleware('guest:admin')->group(function () {
            Route::get('login', [AdminLoginController::class, 'show'])->name('login');
            Route::post('login', [AdminLoginController::class, 'store']);
        });

        // Protected landlord routes
        Route::middleware('auth:admin')->group(function () {
            Route::post('logout', [AdminLoginController::class, 'destroy'])->name('logout');
            Route::resource('tenants', TenantController::class);
        });
    });
}
