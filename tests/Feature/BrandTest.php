<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandTest extends TestCase
{
    use RefreshDatabase;

    private const LOGO = '<span class="logo"><span class="visually-hidden">StudySpace</span></span>';

    private const SYMBOL = '<span class="logo logo-symbol"><span class="visually-hidden">StudySpace</span></span>';

    public function test_paginas_publicas_mostram_a_logo_com_link_para_o_inicio(): void
    {
        foreach (['home', 'login', 'register', 'password.request'] as $route) {
            $this->get(route($route))->assertOk()
                ->assertSeeInOrder(['<a class="brand" href="'.route('home').'">', self::LOGO, '</a>'], false);
        }
    }

    public function test_area_interna_mostra_a_logo_na_sidebar_e_o_livro_no_topo_do_celular(): void
    {
        $this->actingAs(User::factory()->create())->get(route('dashboard'))->assertOk()
            ->assertSeeInOrder([
                '<a class="brand" href="'.route('dashboard').'">', self::SYMBOL, '</a>',
                '<a class="brand sidebar-brand" href="'.route('dashboard').'">', self::LOGO, '</a>',
            ], false);
    }

    public function test_menu_do_celular_continua_com_nome_para_leitores_de_tela(): void
    {
        $this->actingAs(User::factory()->create())->get(route('dashboard'))
            ->assertSee('aria-labelledby="menu-lateral-titulo"', false)
            ->assertSee('id="menu-lateral-titulo">Menu</p>', false);
    }

    public function test_pagina_de_erro_mostra_a_logo(): void
    {
        $this->get('/nao-existe')->assertNotFound()->assertSee(self::LOGO, false);
    }

    public function test_emails_mostram_a_logo_com_o_nome_no_lugar_da_imagem_bloqueada(): void
    {
        $user = User::factory()->create();

        foreach ([new VerifyEmail, new ResetPassword('token')] as $notification) {
            $html = (string) $notification->toMail($user)->render();

            $this->assertStringContainsString('src="'.asset('logo-email.png').'"', $html);
            $this->assertStringContainsString('alt="StudySpace"', $html);
        }
    }

    public function test_icone_da_aba_tem_uma_versao_por_tema_em_todas_as_paginas(): void
    {
        $responses = [
            $this->get(route('home')),
            $this->get('/nao-existe')->assertNotFound(),
            $this->actingAs(User::factory()->create())->get(route('dashboard')),
        ];

        foreach ($responses as $response) {
            $response
                ->assertSee('href="'.asset('favicon-light.png').'" media="(prefers-color-scheme: light)"', false)
                ->assertSee('href="'.asset('favicon-dark.png').'" media="(prefers-color-scheme: dark)"', false);
        }
    }

    public function test_arquivos_publicos_da_marca_sao_imagens(): void
    {
        foreach (['favicon-light.png', 'favicon-dark.png', 'favicon.ico', 'logo-email.png'] as $file) {
            $this->assertNotFalse(getimagesize(public_path($file)), $file);
        }
    }
}
