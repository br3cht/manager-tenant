<?php

namespace App\Repository;

use App\Dto\User\UserCreateInput;
use App\Dto\User\UserUpdateInput;
use App\Models\User;

class UserRepository
{
    public function index() {}

    public function store(UserCreateInput $input): void
    {
        User::create($input->toArray());
    }

    public function update(User $user, UserUpdateInput $input): void
    {
        $user->update($input->toArray());
    }
}
