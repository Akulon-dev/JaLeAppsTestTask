<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    public function create(array $data): User
    {
        return User::create($data);
    }

    public function existsByEmailHmac(string $hmac): bool
    {
        return User::where('email_hmac', $hmac)->exists();
    }

    public function findById(int $id): ?User
    {
        return User::find($id);
    }

    public function findByEmailHmac(string $hmac): ?User
    {
        return User::where('email_hmac', $hmac)->first();
    }
}
