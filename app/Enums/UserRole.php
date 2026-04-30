<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Wartawan = 'wartawan';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Wartawan => 'Wartawan',
        };
    }
}
