<?php

namespace App\Repository;

use App\Dto\Tenant\TenantIndexInput;
use App\Models\Tenant;

class TenantRepository
{
    public function index(TenantIndexInput $input)
    {
        return Tenant::query()
            ->paginate(page: $input->page, perPage: $input->perPage);
    }

    public function store(string $tenantId): Tenant
    {
        $tenant = Tenant::create(['id' => $tenantId]);
        $tenant->domains()->create(['domain' => $tenantId . 'manager.com']);

        return $tenant;
    }
}
