<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

class UserInitialsTest extends TestCase
{
    #[TestWith(['Ana Souza', 'AS'])]
    #[TestWith(['Maria Clara da Silva', 'MS'])]
    #[TestWith(['érica', 'É'])]
    #[TestWith(['  joão   ávila ', 'JÁ'])]
    public function test_iniciais_usam_o_primeiro_e_o_ultimo_nome(string $name, string $initials): void
    {
        $this->assertSame($initials, (new User(['name' => $name]))->initials());
    }
}
