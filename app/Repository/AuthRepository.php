<?php

namespace App\Repository;

use App\DTO\Auth\LoginInput;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthRepository
{
    public function authenticate(LoginInput $input)
    {
        $user = User::where('email', $input->email)->first();
        if (empty($user) || !Hash::check($input->password, $user->password)) {
            throw new Exception("Usuario ou senha incorreta", 422);
        }

        return $user->createToken($input->device)->plainTextToken;
    }

    public function storeForgetPassword(string $email, string $token)
    {
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => $token,
                'created_at' => Carbon::now(),
            ]
        );
    }
}
