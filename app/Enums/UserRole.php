<?php

namespace App\Enums;

enum UserRole: string
{
    case Student = 'student';
    case Administrator = 'administrator';

    public function label(): string
    {
        return match ($this) {
            self::Student => 'Estudante',
            self::Administrator => 'Administrador',
        };
    }
}
