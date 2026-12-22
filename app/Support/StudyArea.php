<?php

namespace App\Support;

use App\Models\StudyItem;
use App\Models\Subject;
use App\Models\User;

/**
 * Endereço dos itens pessoais de uma disciplina.
 */
class StudyArea
{
    /**
     * A página da disciplina, ou a lista avulsa para quem mudou de curso ou teve
     * a disciplina inativada e ainda guarda itens nela.
     */
    public static function url(User $user, Subject $subject): string
    {
        return $user->can('create', [StudyItem::class, $subject])
            ? route('subjects.show', $subject).'#meus-materiais'
            : route('study.index', $subject);
    }
}
