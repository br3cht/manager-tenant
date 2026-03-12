<?php

namespace App\Dto\Auth;

class ForgetInput
{
    public function __construct(
        public readonly string $email
    ) {}
}
