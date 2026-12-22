<?php

namespace Tests\Unit;

use App\Enums\EnrollmentStatus;
use PHPUnit\Framework\TestCase;

class EnrollmentStatusTest extends TestCase
{
    public function test_situacoes_tem_nome_em_portugues(): void
    {
        $this->assertSame('Não cursada', EnrollmentStatus::NotTaken->label());
        $this->assertSame('Cursando', EnrollmentStatus::InProgress->label());
        $this->assertSame('Concluída', EnrollmentStatus::Completed->label());
    }
}
