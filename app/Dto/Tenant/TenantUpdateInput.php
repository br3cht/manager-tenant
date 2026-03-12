
<?php

namespace App\Service;

use App\Dto\Tenant\TenantIndexInput;
use App\Models\Tenant;
use Illuminate\Pagination\LengthAwarePaginator;

class TenantService
{
    public function index(TenantIndexInput $input): LengthAwarePaginator
    {
        return Tenant::query()->paginate(perPage: $input->perPage, page: $input->page);
    }
}
