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
     * Situações que podem passar para esta. Um convite só volta a esperar
     * resposta quando o dono convida de novo, em StudySharingService::invite.
     *
     * @return array<int, self>
     */
    public function allowedFrom(): array
    {
        return match ($this) {
            self::Accepted, self::Declined => [self::Pending],
            self::Left => [self::Accepted],
            self::Revoked => [self::Pending, self::Accepted],
            self::Pending => [],
        };
    }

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
