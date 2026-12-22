<?php

namespace App\Support;

/**
 * Posição de um período na escala de cor da grade, do azul (0%) ao roxo (100%).
 */
class TermScale
{
    public static function mix(?int $term, int $lastTerm): int
    {
        return $term && $lastTerm > 1 ? (int) round(($term - 1) / ($lastTerm - 1) * 100) : 0;
    }
}
