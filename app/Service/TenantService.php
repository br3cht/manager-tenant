<?php

namespace App\Service;

use App\Dto\Tenant\TenantIndexInput;
use App\Dto\Tenant\TenantStoreInput;
use App\Models\Tenant;
use App\Repository\TenantRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class TenantService
{
    public function __construct(
        private TenantRepository $tenantRepository
    ) {}

    public function index(TenantIndexInput $input): LengthAwarePaginator
    {
        return Tenant::query()->paginate(perPage: $input->perPage, page: $input->page);
    }

    public function store(string $tenantId): void
    {
        $this->tenantRepository->store($tenantId);
    }
}
