<?php

namespace Modules\TenantManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TenantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tenantId = $this->isMethod('PUT') || $this->isMethod('PATCH')
            ? ($this->route('tenant')?->id)
            : null;

        $rules = [
            'name'         => ['required', 'string', 'max:255'],
            'email'        => [
                'required', 'email', 'max:255',
                Rule::unique('tenants', 'email')->ignore($tenantId, 'id'),
            ],
            'password'     => $this->isMethod('POST')
                ? ['required', 'string', 'min:8', 'max:255']
                : ['nullable', 'string', 'min:8', 'max:255'],
            'is_active'    => ['required', 'boolean'],
            'active_until' => ['nullable', 'date', 'after_or_equal:today'],
            'domain'       => $this->domainRules(),
        ];

        if ($this->isMethod('POST')) {
            $rules['id'] = [
                'required', 'string', 'max:255',
                'regex:/^[a-z0-9\-]+$/',
                Rule::unique('tenants', 'id'),
            ];
        }

        return $rules;
    }

    private function domainRules(): array
    {
        $currentDomainId = null;

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $tenant = $this->route('tenant');
            if ($tenant instanceof \App\Models\Tenant) {
                $currentDomainId = $tenant->domains()->first()?->id;
            }
        }

        return [
            'required', 'string', 'max:255',
            Rule::unique('domains', 'domain')->ignore($currentDomainId),
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('is_active')) {
            $this->merge(['is_active' => filter_var($this->input('is_active'), FILTER_VALIDATE_BOOLEAN)]);
        }

        // Convert empty password string to null so the nullable rule passes on update.
        if (($this->isMethod('PUT') || $this->isMethod('PATCH')) && $this->input('password') === '') {
            $this->merge(['password' => null]);
        }
    }

    public function messages(): array
    {
        return [
            'id.regex'                    => 'The tenant ID may only contain lowercase letters, numbers, and hyphens.',
            'domain.unique'               => 'This domain is already in use by another tenant.',
            'email.unique'                => 'This email is already registered to another tenant.',
            'active_until.after_or_equal' => 'The active until date must be today or later.',
            'password.required'           => 'A password is required when creating a tenant.',
            'password.min'                => 'The password must be at least 8 characters.',
        ];
    }
}
