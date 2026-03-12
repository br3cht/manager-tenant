<?php

namespace App\Dto\Auth;

class LoginInput
{
    public function __construct(
        public readonly string $email,
        public readonly string $password,
        public readonly string $device
    ) {}
}
