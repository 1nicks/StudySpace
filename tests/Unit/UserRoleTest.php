<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use PHPUnit\Framework\TestCase;

class UserRoleTest extends TestCase
{
    public function test_perfis_tem_nome_em_portugues(): void
    {
        $this->assertSame('Estudante', UserRole::Student->label());
        $this->assertSame('Administrador', UserRole::Administrator->label());
    }
}
