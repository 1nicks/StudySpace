<?php

namespace App\Enums;

enum MaterialType: string
{
    case Link = 'link';
    case File = 'file';
    case Text = 'text';

    public function label(): string
    {
        return match ($this) {
            self::Link => 'Link',
            self::File => 'Arquivo',
            self::Text => 'Texto',
        };
    }
}
