<?php

namespace App\Repository;

use App\Dto\Tenant\TenantStoreInput;
use App\Models\Business;

class BusinessRepository
{
    public function storedWithEmail(string $email): bool
    {
        return (Business::where('email', $email))->exists();
    }

    public function create(string $tenantId, TenantStoreInput $input)
    {
        $dataToCreate = array_merge(['tenant_id' => $tenantId], $input->toArray());

        Business::create($dataToCreate);
    }
}
