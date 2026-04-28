<?php

namespace Modules\RBAC\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Modules\RBAC\Http\Requests\Tenant\StoreRoleRequest;
use Modules\RBAC\Http\Requests\Tenant\UpdateRoleRequest;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')
            ->where('guard_name', 'web')
            ->whereNotIn('name', ['Super Admin'])
            ->get()
            ->map(fn (Role $role) => [
                'id'          => $role->id,
                'name'        => $role->name,
                'permissions' => $role->permissions->pluck('name'),
            ]);

        return Inertia::render('Tenant/Roles/Index', compact('roles'));
    }

    public function create()
    {
        return Inertia::render('Tenant/Roles/Create', [
            'permissions' => $this->allPermissions(),
        ]);
    }

    public function store(StoreRoleRequest $request)
    {
        $role = Role::create([
            'name'       => $request->name,
            'guard_name' => 'web',
        ]);

        if ($request->filled('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('tenant.roles.index')
            ->with('success', 'Role created successfully.');
    }

    public function edit(Role $role)
    {
        return Inertia::render('Tenant/Roles/Edit', [
            'role' => [
                'id'          => $role->id,
                'name'        => $role->name,
                'permissions' => $role->permissions->pluck('name'),
            ],
            'permissions' => $this->allPermissions(),
        ]);
    }

    public function update(UpdateRoleRequest $request, Role $role)
    {
        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions ?? []);

        return redirect()->route('tenant.roles.index')
            ->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        if (in_array($role->name, ['Super Admin', 'Admin'])) {
            return redirect()->route('tenant.roles.index')
                ->with('error', 'Cannot delete system roles.');
        }

        $role->delete();

        return redirect()->route('tenant.roles.index')
            ->with('success', 'Role deleted successfully.');
    }

    private function allPermissions(): array
    {
        return Permission::where('guard_name', 'web')
            ->orderBy('name')
            ->pluck('name')
            ->toArray();
    }
}
