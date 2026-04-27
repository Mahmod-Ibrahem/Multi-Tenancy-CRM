<?php

namespace Modules\TenantManagement\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Modules\TenantManagement\Http\Requests\TenantRequest;
use Modules\TenantManagement\Http\Resources\TenantResource;
use Throwable;

class TenantController extends Controller
{
    public function index(): Response
    {
        $tenants = Tenant::with('domains')
            ->latest()
            ->paginate(15);

        return Inertia::render('Landlord/TenantManagement/Tenants/Index', [
            'tenants' => TenantResource::collection($tenants),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Landlord/TenantManagement/Tenants/Create');
    }

    public function store(TenantRequest $request)
    {
        Cache::put("tenant:super-admin-password:{$request->id}", $request->password, now()->addMinutes(5));

        $tenant = null;

        try {
            $tenant = Tenant::create([
                'id'           => $request->id,
                'name'         => $request->name,
                'email'        => $request->email,
                'is_active'    => (bool) $request->is_active,
                'active_until' => $request->active_until,
            ]);

            $tenant->domains()->create(['domain' => $request->domain]);
        } catch (Throwable $e) {

            if ($tenant && $tenant->exists) {
                try {
                    $tenant->delete();
                } catch (Throwable $cleanupError) {
                    report($cleanupError);
                }
            }
            Cache::forget("tenant:super-admin-password:{$request->id}");

            throw $e;
        }

        return redirect()
            ->route('admin.tenants.show', $tenant)
            ->with('success', 'تم إنشاء المستأجر بنجاح.')
            ->with('super_admin_credentials', [
                'email'    => $tenant->email,
                'password' => $request->password,
            ]);
    }

    public function show(Tenant $tenant): Response
    {
        return Inertia::render('Landlord/TenantManagement/Tenants/Show', [
            'tenant' => new TenantResource($tenant->load('domains')),
        ]);
    }

    public function edit(Tenant $tenant): Response
    {
        return Inertia::render('Landlord/TenantManagement/Tenants/Edit', [
            'tenant' => new TenantResource($tenant->load('domains')),
        ]);
    }

    public function update(TenantRequest $request, Tenant $tenant)
    {
        // Cache before the transaction so the TenantUpdated listener can sync to the tenant DB.
        if ($tenant->email !== $request->email || ! empty($request->password)) {
            Cache::put("tenant:credentials-sync:{$tenant->id}", [
                'old_email' => $tenant->email,
                'new_email' => $request->email,
                'password'  => $request->password,
            ], now()->addMinutes(5));
        }

        DB::transaction(function () use ($request, $tenant) {
            $tenant->update([
                'name'         => $request->name,
                'email'        => $request->email,
                'is_active'    => (bool) $request->is_active,
                'active_until' => $request->active_until,
            ]);

            $primaryDomain = $tenant->domains()->first();
            if ($primaryDomain) {
                $primaryDomain->update(['domain' => $request->domain]);
            } else {
                $tenant->domains()->create(['domain' => $request->domain]);
            }
        });

        return redirect()
            ->route('admin.tenants.show', $tenant)
            ->with('success', 'تم تحديث المستأجر بنجاح.');
    }

    public function destroy(Tenant $tenant)
    {
        try {
            $tenant->delete();
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('admin.tenants.index')
                ->with('error', 'تعذّر حذف قاعدة بيانات المستأجر. تم الإبلاغ عن الخطأ، يرجى المحاولة لاحقاً أو التواصل مع المسؤول.');
        }

        return redirect()
            ->route('admin.tenants.index')
            ->with('success', 'تم حذف المستأجر وقاعدة بياناته بنجاح.');
    }
}
