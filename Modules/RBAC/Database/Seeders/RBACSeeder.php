<?php

namespace Modules\RBAC\Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RBACSeeder extends Seeder
{
    private array $permissions = [
        'view dashboard',
        'view users',   'create users',   'edit users',   'delete users',
        'view roles',   'create roles',   'edit roles',   'delete roles',
    ];

    private array $roles = [
        'Super Admin' => null, // null = all permissions
        'Admin' => [
            'view dashboard',
            'view users', 'create users', 'edit users', 'delete users',
            'view roles',
        ],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach ($this->permissions as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        foreach ($this->roles as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($perms ?? $this->permissions);
        }
    }
}
