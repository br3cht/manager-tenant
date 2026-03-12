<?php

namespace App\Services;

use App\DTO\Auth\LoginInput;
use App\Models\User;
use App\Repository\AuthRepository;

class AuthService
{
    public function __construct(
        private AuthRepository $authRepository
    ) {}

    public function authenticate(LoginInput $input): string
    {
        return $this->authRepository->authenticate($input);
    }

    public function logout(User $user)
    {
        $user->tokens()->delete();
    }
}
