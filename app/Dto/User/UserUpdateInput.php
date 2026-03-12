<?php

namespace App\DTO\User;

use App\DTO\DTOInterface;

class UserUpdateInput implements DTOInterface
{
    public function __construct(
        public readonly string $name,
        public readonly string $userId,
        public readonly string $password,
        public readonly string $email
    ) {}

    public static function fromArray(array $data)
    {
        return new self(
            name: $data['name'],
            userId: $data['user_id'],
            password: $data['password'],
            email: $data['email']
        );
    }

    public function toArray()
    {
        return [
            'name' => $this->name,
            'password' => $this->password,
            'email' => $this->email
        ];
    }
}
