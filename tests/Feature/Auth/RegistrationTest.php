<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return [
            'name' => 'Ana Souza',
            'email' => 'ana@example.com',
            'password' => 'segredo123',
            'password_confirmation' => 'segredo123',
            'course_id' => $overrides['course_id'] ?? Course::factory()->create()->id,
            ...$overrides,
        ];
    }

    public function test_tela_de_cadastro_lista_somente_cursos_ativos(): void
    {
        $active = Course::factory()->create(['name' => 'Direito']);
        $inactive = Course::factory()->inactive()->create(['name' => 'Agronomia']);

        $this->get(route('register'))->assertOk()->assertSee($active->name)->assertDontSee($inactive->name);
    }

    public function test_tela_de_cadastro_avisa_quando_nao_ha_curso(): void
    {
        $this->get(route('register'))->assertOk()->assertSee('O cadastro ainda não está aberto');
    }

    public function test_estudante_cria_a_propria_conta_e_entra(): void
    {
        $course = Course::factory()->create();

        $this->post(route('register.store'), $this->payload(['course_id' => $course->id, 'email' => 'Ana@Example.com']))
            ->assertRedirect(route('dashboard'));

        $user = User::sole();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('ana@example.com', $user->email);
        $this->assertSame(UserRole::Student, $user->role);
        $this->assertTrue($user->is_active);
        $this->assertTrue($user->course->is($course));
        $this->assertTrue(Hash::check('segredo123', $user->password));
    }

    public function test_cadastro_ignora_perfil_enviado_na_requisicao(): void
    {
        $this->post(route('register.store'), $this->payload(['role' => 'administrator', 'is_active' => '0']));

        $this->assertSame(UserRole::Student, User::sole()->role);
        $this->assertTrue(User::sole()->is_active);
    }

    public function test_cadastro_exige_os_campos_obrigatorios_com_mensagens_em_portugues(): void
    {
        $this->post(route('register.store'), [])->assertSessionHasErrors([
            'name' => 'Preencha o campo nome.',
            'email' => 'Preencha o campo e-mail.',
            'course_id' => 'Preencha o campo curso.',
            'password' => 'Preencha o campo senha.',
        ]);

        $this->assertGuest();
    }

    public function test_cadastro_recusa_email_ja_usado(): void
    {
        User::factory()->create(['email' => 'ana@example.com']);

        $this->post(route('register.store'), $this->payload(['email' => 'ANA@example.com']))
            ->assertSessionHasErrors(['email' => 'Já existe uma conta com este e-mail.']);
    }

    public function test_cadastro_recusa_curso_inativo(): void
    {
        $course = Course::factory()->inactive()->create();

        $this->post(route('register.store'), $this->payload(['course_id' => $course->id]))
            ->assertSessionHasErrors('course_id');
    }

    public function test_cadastro_recusa_senha_fraca_ou_sem_confirmacao(): void
    {
        $this->post(route('register.store'), $this->payload(['password' => 'curta1', 'password_confirmation' => 'curta1']))
            ->assertSessionHasErrors('password');
        $this->post(route('register.store'), $this->payload(['password' => 'somenteletras', 'password_confirmation' => 'somenteletras']))
            ->assertSessionHasErrors('password');
        $this->post(route('register.store'), $this->payload(['password_confirmation' => 'diferente123']))
            ->assertSessionHasErrors('password');

        $this->assertSame(0, User::count());
    }
}
