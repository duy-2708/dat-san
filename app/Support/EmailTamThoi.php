<?php

namespace App\Support;

use Illuminate\Support\Str;

class EmailTamThoi
{
    public const MIEN = [
        'mailinator.com', 'guerrillamail.com', 'guerrillamail.net', 'guerrillamailblock.com', '10minutemail.com',
        'tempmail.com', 'temp-mail.org', 'yopmail.com', 'trashmail.com', 'sharklasers.com', 'throwawaymail.com',
        'getnada.com', 'dispostable.com', 'maildrop.cc', 'fakeinbox.com', 'mailnesia.com', 'mohmal.com',
    ];

    public static function coTheTam(?string $email): bool
    {
        $mien = Str::after(Str::lower(trim((string) $email)), '@');

        return in_array($mien, self::MIEN, true);
    }
}
