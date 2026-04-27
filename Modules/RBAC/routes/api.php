<?php

use Illuminate\Support\Facades\Route;
use Modules\RBAC\Http\Controllers\RoleController;
use Modules\RBAC\Http\Controllers\PermissionController;

/*
|--------------------------------------------------------------------------
| RBAC Module API Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'role:Super Admin'])->group(function () {
    // Roles
    Route::apiResource('roles', RoleController::class);
    Route::post('roles/{role}/permissions', [RoleController::class, 'syncPermissions']);

    // Permissions
    Route::apiResource('permissions', PermissionController::class);
});
