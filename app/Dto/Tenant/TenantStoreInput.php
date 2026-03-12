<?php

namespace App\Dto\Tenant;

use App\Dto\DtoInterface;

class TenantStoreInput implements DtoInterface
{
    public function __construct(
        public readonly string $name,
        public readonly string $phone,
        public readonly string $email
    ) {}

    public static function fromArray(array $data)
    {
        return new self(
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
