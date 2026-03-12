<?php

namespace App\Http\Controllers;

use App\DTO\Auth\LoginInput;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $data = $request->validated();

        $input = new LoginInput(
            email: $data['email'],
            password: $data['password'],
            device: $data['device']
        );

        $token = $this->authService->authenticate($input);

        return response()->json([
            'message' => 'Login realizado com sucesso',
            'token' => $token,
            'token_type' => 'Bearer',
        ], 200);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        $this->authService->logout($user);

        return response()->json([
            'message' => 'Logout realizado com sucesso',
        ], 200);
    }
}
