<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_tela_de_entrada_abre(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Esqueci a senha')->assertSee('name="_token"', false);
    }

    public function test_usuario_entra_com_credenciais_validas(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), ['email' => strtoupper($user->email), 'password' => 'password'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_usuario_volta_para_a_pagina_que_tentou_abrir(): void
    {
        $admin = User::factory()->administrator()->create();

        $this->get(route('admin.courses.index'))->assertRedirect(route('login'));

        $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.courses.index'));
    }

    public function test_credenciais_invalidas_sao_recusadas_com_a_mesma_mensagem(): void
    {
        $user = User::factory()->create();
        $error = ['email' => 'E-mail ou senha incorretos.'];

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'errada'])->assertSessionHasErrors($error);
        $this->post(route('login.store'), ['email' => 'ninguem@example.com', 'password' => 'errada'])->assertSessionHasErrors($error);

        $this->assertGuest();
    }

    public function test_usuario_inativo_nao_entra(): void
    {
        $user = User::factory()->inactive()->create();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors(['email' => 'Sua conta está inativa. Procure um administrador.']);

        $this->assertGuest();
    }

    public function test_situacao_inativa_nao_e_revelada_com_senha_errada(): void
    {
        $user = User::factory()->inactive()->create();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'errada'])
            ->assertSessionHasErrors(['email' => 'E-mail ou senha incorretos.']);
    }

    public function test_entrada_e_bloqueada_depois_de_cinco_tentativas(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 5) as $attempt) {
            $this->post(route('login.store'), ['email' => $user->email, 'password' => 'errada']);
        }

        $response = $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Muitas tentativas de entrada', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_usuario_sai_e_perde_o_acesso(): void
    {
        $this->actingAs(User::factory()->create())->post(route('logout'))->assertRedirect(route('home'));

        $this->assertGuest();
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_area_protegida_exige_entrada(): void
    {
        foreach (['dashboard', 'admin.courses.index', 'admin.subjects.index', 'admin.users.index'] as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }
    }

    public function test_sessao_de_quem_foi_inativado_e_encerrada(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('dashboard'))->assertOk();

        $user->is_active = false;
        $user->save();

        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_quem_ja_entrou_nao_ve_a_tela_de_entrada(): void
    {
        $this->actingAs(User::factory()->create())->get(route('login'))->assertRedirect(route('dashboard'));
    }
}
