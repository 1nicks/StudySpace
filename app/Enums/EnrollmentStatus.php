<?php

namespace App\Enums;

enum EnrollmentStatus: string
{
    case NotTaken = 'not_taken';
    case InProgress = 'in_progress';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::NotTaken => 'Não cursada',
            self::InProgress => 'Cursando',
            self::Completed => 'Concluída',
        };
    }
}
