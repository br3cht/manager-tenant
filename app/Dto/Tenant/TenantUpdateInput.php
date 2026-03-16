<?php

namespace App\Dto\Tenant;

class TenantUpdateInput
{
    public function __construct(
        public readonly string $tenantId,
        public readonly string $name,
        public readonly string $phone,
        public readonly string $email
    ) {}

    public static function fromArray(array $data)
    {
        return new self(
            tenantId: $data['tenant_id'],
            name: $data['name'],
            phone: $data['phone'],
            email: $data['email']
        );
    }

    public function toArray()
    {
        return [
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email
        ];
    }
}
