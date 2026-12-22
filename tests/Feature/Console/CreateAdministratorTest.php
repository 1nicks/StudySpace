<?php

namespace Tests\Feature\Console;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateAdministratorTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD_QUESTION = 'Senha (mínimo de 8 caracteres, com letras e números)';

    public function test_comando_cria_administrador(): void
    {
        $this->artisan('studyspace:criar-admin')
            ->expectsQuestion('Nome', 'Admin')
            ->expectsQuestion('E-mail', 'Admin@Example.com')
            ->expectsQuestion(self::PASSWORD_QUESTION, 'segredo123')
            ->expectsQuestion('Repita a senha', 'segredo123')
            ->assertSuccessful();

        $user = User::sole();
        $this->assertSame('admin@example.com', $user->email);
        $this->assertTrue($user->isAdministrator());
        $this->assertNull($user->course_id);
    }

    public function test_comando_recusa_dados_invalidos(): void
    {
        $this->artisan('studyspace:criar-admin')
            ->expectsQuestion('Nome', 'Admin')
            ->expectsQuestion('E-mail', 'invalido')
            ->expectsQuestion(self::PASSWORD_QUESTION, '123')
            ->expectsQuestion('Repita a senha', '456')
            ->assertFailed();

        $this->assertSame(0, User::count());
    }
}
