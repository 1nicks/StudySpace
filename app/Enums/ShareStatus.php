<?php

namespace App\Enums;

enum ShareStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Declined = 'declined';
    case Revoked = 'revoked';
    case Left = 'left';

    /**
     * Situação como o dono do item a vê.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Aguardando resposta',
            self::Accepted => 'Tem acesso',
            self::Declined => 'Recusou o convite',
            self::Revoked => 'Acesso retirado',
            self::Left => 'Saiu',
        };
    }
}
