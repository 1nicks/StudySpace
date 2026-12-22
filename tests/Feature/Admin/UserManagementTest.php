<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $administrator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->administrator = User::factory()->administrator()->create();
    }

    public function test_administrador_cadastra_estudante_com_curso(): void
    {
        $course = Course::factory()->create();

        $this->actingAs($this->administrator)->post(route('admin.users.store'), [
            'name' => 'Bruno', 'email' => 'bruno@example.com', 'role' => 'student', 'course_id' => $course->id,
            'password' => 'segredo123', 'password_confirmation' => 'segredo123',
        ])->assertRedirect(route('admin.users.index'));

        $user = User::where('email', 'bruno@example.com')->sole();
        $this->assertSame(UserRole::Student, $user->role);
        $this->assertTrue($user->course->is($course));
    }

    public function test_estudante_precisa_de_curso_e_administrador_nao_recebe_curso(): void
    {
        $course = Course::factory()->create();
        $data = ['name' => 'Carla', 'email' => 'carla@example.com', 'password' => 'segredo123', 'password_confirmation' => 'segredo123'];
        $this->actingAs($this->administrator);

        $this->post(route('admin.users.store'), [...$data, 'role' => 'student'])->assertSessionHasErrors('course_id');
        $this->post(route('admin.users.store'), [...$data, 'role' => 'administrator', 'course_id' => $course->id])
            ->assertSessionHasNoErrors();

        $user = User::where('email', 'carla@example.com')->sole();
        $this->assertTrue($user->isAdministrator());
        $this->assertNull($user->course_id);
    }

    public function test_cadastro_recusa_email_repetido_e_perfil_inexistente(): void
    {
        $this->actingAs($this->administrator)->post(route('admin.users.store'), [
            'name' => 'Outro', 'email' => $this->administrator->email, 'role' => 'dono',
            'password' => 'segredo123', 'password_confirmation' => 'segredo123',
        ])->assertSessionHasErrors(['email', 'role']);
    }

    public function test_administrador_edita_usuario_e_muda_o_perfil(): void
    {
        $user = User::factory()->create();
        $password = $user->password;
        $this->actingAs($this->administrator);

        $this->get(route('admin.users.edit', $user))->assertOk()->assertSee($user->email);
        $this->put(route('admin.users.update', $user), ['name' => 'Novo Nome', 'email' => $user->email, 'role' => 'administrator'])
            ->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('Novo Nome', $user->name);
        $this->assertTrue($user->isAdministrator());
        $this->assertNull($user->course_id);
        $this->assertSame($password, $user->password);
    }

    public function test_trocar_o_email_desfaz_a_confirmacao(): void
    {
        $user = User::factory()->create();
        $data = ['name' => 'Novo Nome', 'role' => 'student', 'course_id' => $user->course_id];
        $this->actingAs($this->administrator);

        $this->put(route('admin.users.update', $user), [...$data, 'email' => $user->email])->assertSessionHasNoErrors();
        $this->assertTrue($user->refresh()->hasVerifiedEmail());

        $this->put(route('admin.users.update', $user), [...$data, 'email' => 'outro@example.com'])->assertSessionHasNoErrors();
        $this->assertFalse($user->refresh()->hasVerifiedEmail());
    }

    public function test_estudante_pode_continuar_no_curso_que_ficou_inativo(): void
    {
        $user = User::factory()->for(Course::factory()->inactive())->create();

        $this->actingAs($this->administrator)->put(route('admin.users.update', $user), [
            'name' => 'Novo Nome', 'email' => $user->email, 'role' => 'student', 'course_id' => $user->course_id,
        ])->assertSessionHasNoErrors();
    }

    public function test_administrador_nao_muda_o_proprio_perfil_nem_a_propria_situacao(): void
    {
        $course = Course::factory()->create();
        $this->actingAs($this->administrator);

        $this->put(route('admin.users.update', $this->administrator), [
            'name' => 'Eu', 'email' => $this->administrator->email, 'role' => 'student', 'course_id' => $course->id,
        ])->assertSessionHasErrors(['role' => 'Você não pode alterar o próprio perfil.']);
        $this->patch(route('admin.users.status', $this->administrator), ['is_active' => '0'])->assertForbidden();

        $this->administrator->refresh();
        $this->assertTrue($this->administrator->isAdministrator());
        $this->assertTrue($this->administrator->is_active);
    }

    public function test_administrador_edita_os_proprios_dados(): void
    {
        $this->actingAs($this->administrator);

        $this->get(route('admin.users.edit', $this->administrator))->assertOk()->assertSee('Você não pode alterar o próprio perfil');
        $this->put(route('admin.users.update', $this->administrator), [
            'name' => 'Nome Corrigido', 'email' => $this->administrator->email, 'role' => 'administrator',
        ])->assertSessionHasNoErrors();

        $this->assertSame('Nome Corrigido', $this->administrator->fresh()->name);
    }

    public function test_administrador_inativa_e_reativa_usuario_sem_apagar(): void
    {
        $user = User::factory()->create();
        $this->actingAs($this->administrator);

        $this->patch(route('admin.users.status', $user), ['is_active' => '0'])->assertSessionHas('status', 'Usuário inativado.');
        $this->assertFalse($user->fresh()->is_active);
        $this->patch(route('admin.users.status', $user), ['is_active' => '1'])->assertSessionHas('status', 'Usuário ativado.');
        $this->assertTrue($user->fresh()->is_active);

        $this->delete("/admin/usuarios/{$user->id}")->assertMethodNotAllowed();
        $this->assertModelExists($user);
    }

    public function test_listagem_mostra_data_brasileira_e_nao_expoe_senha(): void
    {
        $user = User::factory()->create(['created_at' => '2026-03-09 10:00:00']);

        $this->actingAs($this->administrator)->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('09/03/2026')
            ->assertDontSee($user->password)
            ->assertDontSee($user->remember_token);

        $this->assertArrayNotHasKey('password', $user->toArray());
        $this->assertArrayNotHasKey('remember_token', $user->toArray());
    }

    public function test_estudante_nao_acessa_a_gestao_de_usuarios(): void
    {
        $student = User::factory()->create();
        $target = User::factory()->create();
        $this->actingAs($student);

        $this->get(route('admin.users.index'))->assertForbidden();
        $this->get(route('admin.users.create'))->assertForbidden();
        $this->post(route('admin.users.store'), ['name' => 'X'])->assertForbidden();
        $this->get(route('admin.users.edit', $target))->assertForbidden();
        $this->put(route('admin.users.update', $student), ['role' => 'administrator'])->assertForbidden();
        $this->patch(route('admin.users.status', $target), ['is_active' => '0'])->assertForbidden();

        $this->assertFalse($student->fresh()->isAdministrator());
        $this->assertTrue($target->fresh()->is_active);
    }
}
