<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Developer = 'developer';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Developer => 'Desarrollador',
        };
    }
}
