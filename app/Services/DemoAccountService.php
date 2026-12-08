<?php

namespace App\Services;

use App\Models\User;

class DemoAccountService
{
    public static function enabled(): bool
    {
        return config('environment') === 'development';
    }

    public static function accounts(): array
    {
        return self::enabled() ? (require __DIR__ . '/../../config/demo_accounts.php') : [];
    }

    /** Buat akun demo yang belum ada (hanya mode development). */
    public static function ensure(): void
    {
        foreach (self::accounts() as $a) {
            if (User::findByEmail($a['email']) === null) {
                User::create($a['name'], $a['email'], $a['password']);
            }
        }
    }
}
