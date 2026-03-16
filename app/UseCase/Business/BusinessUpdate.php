<?php

namespace App\UseCase\Business;

use App\Dto\Tenant\TenantUpdateInput;
use App\Models\Business;

class BusinessUpdate
{
    public function execute(TenantUpdateInput $input): void
    {
        Business::query()->where('tenant_id', $input->tenantId)
            ->update($input->toArray());
    }
}
