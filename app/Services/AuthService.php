<?php

namespace App\Services;

use App\Helper\EmailHmac;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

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

    public function login(array $data): array
    {
        $hmac = EmailHmac::make($data['email']);
        $user = $this->userRepository->findByEmailHmac($hmac);

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => [__('auth.failed')],
            ]);
        }

        $token = $user->createToken('auth')->plainTextToken;

        return ['token' => $token];
    }
}
