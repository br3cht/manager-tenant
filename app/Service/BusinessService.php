<?php

namespace App\Service;

use App\Dto\Tenant\TenantUpdateInput;
use App\Models\Business;

class BusinessService
{
    public function update(TenantUpdateInput $input): void
    {
        Business::update($input->toArray());
    }
}
