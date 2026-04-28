<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\RBAC\Http\Controllers\Tenant\AuthController;
use Modules\RBAC\Http\Controllers\Tenant\DashboardController;
use Modules\RBAC\Http\Controllers\Tenant\RoleController;
use Modules\RBAC\Http\Controllers\Tenant\UserController;

// ── Root redirect ─────────────────────────────────────────────────────────────
Route::get('/', function () {
    return auth()->check()
        ? redirect('/dashboard')
        : redirect('/login');
});

// ── Guest ─────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// ── Authenticated ──────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('tenant.dashboard')
        ->middleware('permission:view dashboard');

    // ── User Management (Super Admin | Admin) ─────────────────────────────────
    Route::middleware('role:Super Admin|Admin')
        ->prefix('dashboard')
        ->name('tenant.')
        ->group(function () {
            Route::get('/users',             [UserController::class, 'index'])  ->name('users.index')  ->middleware('permission:view users');
            Route::get('/users/create',      [UserController::class, 'create'])->name('users.create') ->middleware('permission:create users');
            Route::post('/users',            [UserController::class, 'store']) ->name('users.store')  ->middleware('permission:create users');
            Route::get('/users/{user}/edit', [UserController::class, 'edit'])  ->name('users.edit')   ->middleware('permission:edit users');
            Route::put('/users/{user}',      [UserController::class, 'update'])->name('users.update') ->middleware('permission:edit users');
            Route::delete('/users/{user}',   [UserController::class, 'destroy'])->name('users.destroy')->middleware('permission:delete users');
        });

    // ── Role Management (Super Admin only) ────────────────────────────────────
    Route::middleware('role:Super Admin')
        ->prefix('dashboard')
        ->name('tenant.')
        ->group(function () {
            Route::get('/roles',             [RoleController::class, 'index'])  ->name('roles.index')  ->middleware('permission:view roles');
            Route::get('/roles/create',      [RoleController::class, 'create'])->name('roles.create') ->middleware('permission:create roles');
            Route::post('/roles',            [RoleController::class, 'store']) ->name('roles.store')  ->middleware('permission:create roles');
            Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])  ->name('roles.edit')   ->middleware('permission:edit roles');
            Route::put('/roles/{role}',      [RoleController::class, 'update'])->name('roles.update') ->middleware('permission:edit roles');
            Route::delete('/roles/{role}',   [RoleController::class, 'destroy'])->name('roles.destroy')->middleware('permission:delete roles');
        });
});
