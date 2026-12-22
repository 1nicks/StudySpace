<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_pagina_inicial_abre_em_portugues(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('lang="pt-BR"', false)
            ->assertSee('Seu curso e suas disciplinas em um só lugar')
            ->assertSee('Criar conta')
            ->assertSee('Entrar');
    }

    public function test_pagina_inicial_leva_ao_painel_quem_ja_entrou(): void
    {
        $this->actingAs(User::factory()->create())->get('/')->assertSee('Ir para o painel');
    }

    public function test_projeto_usa_idioma_e_fuso_definidos(): void
    {
        $this->assertSame('pt_BR', config('app.locale'));
        $this->assertSame('America/Sao_Paulo', config('app.timezone'));
        $this->assertSame('America/Sao_Paulo', now()->timezoneName);
    }

    public function test_pagina_inexistente_responde_em_portugues(): void
    {
        $this->get('/nao-existe')->assertNotFound()->assertSee('Página não encontrada');
    }

    public function test_verificacao_de_integridade_responde(): void
    {
        $this->get('/up')->assertOk();
    }
}
