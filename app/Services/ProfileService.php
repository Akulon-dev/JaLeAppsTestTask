<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Cache;
use Str;

readonly class ProfileService
{
    public function __construct(
        private UserRepository $userRepository,
    )
    {
    }

    public function getProfile(User $user): array
    {
        $cacheKey = "user_profile_{$user->id}";

        return Cache::remember($cacheKey, now()->addHour(), function () use ($user) {
            $fresh = $this->userRepository->findById($user->id);

            return [
                'email' => $this->maskEmail($fresh->email),
                'is_male' => $fresh->is_male,
            ];
        });
    }

    private function maskEmail(string $email): string
    {
        [$local, $domain] = explode('@', $email);
        $len = Str::length($local);

        $masked = $len <= 3
            ? Str::substr($local, 0, 1) . '***'
            : Str::substr($local, 0, 2) . '***' . Str::substr($local, -1);

        return $masked . '@' . $domain;
    }
}
