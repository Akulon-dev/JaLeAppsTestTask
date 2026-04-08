<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'is_male', 'email', 'password'])]
#[Hidden(['password', 'remember_token', 'email_hmac', 'email_encrypted'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected function email(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->email_encrypted
                ? decrypt($this->email_encrypted)
                : null,
            set: fn (string $value) => [
                'email_encrypted' => encrypt($value),
                'email_hmac' => hash_hmac('sha256', mb_strtolower(trim($value)), config('app.key')),
            ],
        );
    }
}
