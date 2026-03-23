<?php

namespace App\Dto\User;

use App\Dto\DtoInterface;

class UserWithPassword implements DtoInterface
{
    public function __construct(
        public readonly UserCreateInput $user,
        public readonly string $plainPassword
    ) {}

    public static function fromArray(array $data)
    {
        return new self(
            user: UserCreateInput::fromArray($data),
            plainPassword: $data['plainPassword']
        );
    }

    public function toArray()
    {
        return array_merge($this->user->toArray(), [
            'plainPassword' => $this->plainPassword
        ]);
    }
}
