<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;

readonly class AuthService
{
    public function __construct(
        private UserRepository $userRepository,
    )
    {
    }

    public function register(array $data): array
    {
        $user = $this->userRepository->create([
            'name' => $data['name'] ?? explode('@', $data['email'])[0],
            'email' => $data['email'],
            'password' => $data['password'],
            'is_male' => match ($data['gender']) {
                'male' => true,
                'female' => false,
                default => null,
            },
        ]);

        $token = $user->createToken('auth')->plainTextToken;

        return ['token' => $token];
    }
}
