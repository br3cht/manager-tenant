<?php

namespace App\Dto\Tenant;

class TenantIndexInput
{
    public function __construct(
        public readonly int $page,
        public readonly int $perPage
    ) {}
}
