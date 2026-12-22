<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class SidebarTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Links da sidebar no formato [endereço => é a página atual].
     *
     * @return array<string, bool>
     */
    private function sidebarLinks(TestResponse $response): array
    {
        $html = $response->assertOk()->getContent();

        $this->assertSame(1, preg_match('/<nav aria-label="Navegação principal">(.*?)<\/nav>/su', $html, $nav));
        preg_match_all('/<a\b[^>]*href="([^"]+)"[^>]*>/u', $nav[1], $links, PREG_SET_ORDER);

        return array_combine(
            array_column($links, 1),
            array_map(fn (array $link) => str_contains($link[0], 'aria-current="page"'), $links),
        );
    }

    public function test_estudante_ve_o_painel_e_os_compartilhados(): void
    {
        $response = $this->actingAs(User::factory()->create(['name' => 'Bruno Lima']))->get(route('dashboard'));

        $this->assertSame([route('dashboard') => true, route('study.shared') => false], $this->sidebarLinks($response));
        $response->assertSee('Bruno Lima')->assertSee('Estudante')->assertSee('Sair');
    }

    public function test_administrador_ve_os_links_de_gestao_com_a_pagina_atual_marcada(): void
    {
        $this->actingAs(User::factory()->administrator()->create());
        $routes = ['dashboard', 'admin.courses.index', 'admin.subjects.index', 'admin.users.index', 'study.shared'];

        foreach ($routes as $current) {
            $expected = [];

            foreach ($routes as $route) {
                $expected[route($route)] = $route === $current;
            }

            $this->assertSame($expected, $this->sidebarLinks($this->get(route($current))));
        }
    }

    public function test_paginas_internas_mantem_a_secao_marcada(): void
    {
        $course = Course::factory()->create();
        $this->actingAs(User::factory()->administrator()->create());

        foreach ([route('admin.courses.create'), route('admin.courses.edit', $course)] as $url) {
            $this->assertTrue($this->sidebarLinks($this->get($url))[route('admin.courses.index')]);
        }
    }

    public function test_paginas_publicas_nao_tem_sidebar(): void
    {
        foreach (['home', 'login', 'register', 'password.request'] as $route) {
            $this->get(route($route))->assertOk()->assertDontSee('id="menu-lateral"', false);
        }

        $this->actingAs(User::factory()->create())->get(route('home'))->assertDontSee('id="menu-lateral"', false);
    }

    public function test_botao_alterna_a_sidebar_no_computador(): void
    {
        $this->actingAs(User::factory()->create())->get(route('dashboard'))
            ->assertSee('data-sidebar-toggle aria-label="Expandir a sidebar" aria-controls="menu-lateral" aria-expanded="true"', false);
    }

    public function test_itens_mantem_o_nome_ao_lado_do_icone(): void
    {
        $html = $this->actingAs(User::factory()->administrator()->create())->get(route('dashboard'))->getContent();

        preg_match_all('/class="[^"]*sidebar-item[^"]*".*?<svg[^>]*aria-hidden="true".*?<span class="sidebar-label">([^<]+)<\/span>/su', $html, $items);

        $this->assertSame(['Painel', 'Cursos', 'Disciplinas', 'Usuários', 'Compartilhados', 'Sair'], $items[1]);
    }

    public function test_estado_salvo_e_aplicado_antes_do_conteudo_so_na_area_interna(): void
    {
        $this->get(route('home'))->assertDontSee('studyspace:sidebar', false);

        $this->actingAs(User::factory()->create())->get(route('dashboard'))
            ->assertSeeInOrder(['studyspace:sidebar', '</head>', 'id="menu-lateral"'], false);
    }

    public function test_botao_do_celular_controla_a_sidebar(): void
    {
        $this->actingAs(User::factory()->create())->get(route('dashboard'))
            ->assertSee('data-bs-target="#menu-lateral" aria-controls="menu-lateral"', false)
            ->assertSee('id="menu-lateral"', false)
            ->assertSee('aria-label="Fechar o menu"', false);
    }
}
