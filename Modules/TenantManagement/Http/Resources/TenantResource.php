<?php

namespace Modules\TenantManagement\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TenantResource extends JsonResource
{

    public static $wrap = false;
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'name'            => $this->name,
            'email'           => $this->email,
            'is_active'       => (bool) $this->is_active,
            'active_until'    => optional($this->active_until)->toIso8601String(),
            'is_expired'      => $this->resource->isExpired(),
            'is_usable'       => $this->resource->isUsable(),
            'tenancy_db_name' => $this->tenancy_db_name,
            'domain'          => $this->relationLoaded('domains')
                ? $this->domains->first()?->domain
                : null,
            'created_at'      => $this->created_at,
            'updated_at'      => $this->updated_at,
        ];
    }
}
