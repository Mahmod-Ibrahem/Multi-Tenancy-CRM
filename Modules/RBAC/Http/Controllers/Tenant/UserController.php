<?php

namespace Modules\RBAC\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\User;
use Inertia\Inertia;
use Modules\RBAC\Http\Requests\Tenant\StoreUserRequest;
use Modules\RBAC\Http\Requests\Tenant\UpdateUserRequest;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')
            ->whereDoesntHave('roles', fn ($q) => $q->where('name', 'Super Admin'))
            ->latest()
            ->paginate(15)
            ->through(fn (User $user) => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->roles->first()?->name,
            ]);

        return Inertia::render('Tenant/Users/Index', compact('users'));
    }

    public function create()
    {
        return Inertia::render('Tenant/Users/Create', [
            'roles' => $this->availableRoles(),
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password,
        ]);

        $user->assignRole($request->role);

        return redirect()->route('tenant.users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        return Inertia::render('Tenant/Users/Edit', [
            'user'  => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->roles->first()?->name,
            ],
            'roles' => $this->availableRoles(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $user->update(array_filter([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password ?: null,
        ]));

        $user->syncRoles([$request->role]);

        return redirect()->route('tenant.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('tenant.users.index')
            ->with('success', 'User deleted successfully.');
    }

    private function availableRoles(): array
    {
        return Role::where('guard_name', 'web')
            ->whereNotIn('name', ['Super Admin'])
            ->pluck('name')
            ->toArray();
    }
}
