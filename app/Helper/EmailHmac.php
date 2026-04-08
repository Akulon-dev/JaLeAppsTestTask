<?php

namespace App\Helper;

class EmailHmac
{
    public static function make(string $email): string
    {
        return hash_hmac('sha256', mb_strtolower(trim($email)), config('app.key'));
    }
}