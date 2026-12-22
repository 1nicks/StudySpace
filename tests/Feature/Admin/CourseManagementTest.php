<?php

namespace Tests\Feature\Admin;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseManagementTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdministrator(): static
    {
        return $this->actingAs(User::factory()->administrator()->create());
    }

    public function test_administrador_cadastra_cursos_diferentes(): void
    {
        $this->actingAsAdministrator();

        $this->post(route('admin.courses.store'), ['name' => 'Sistemas de Informação', 'acronym' => 'si'])
            ->assertRedirect(route('admin.courses.index'));
        $this->post(route('admin.courses.store'), ['name' => 'Enfermagem', 'acronym' => ''])
            ->assertRedirect(route('admin.courses.index'));

        $this->assertDatabaseHas('courses', ['name' => 'Sistemas de Informação', 'acronym' => 'SI', 'is_active' => true]);
        $this->assertDatabaseHas('courses', ['name' => 'Enfermagem', 'acronym' => null]);

        $this->get(route('admin.courses.index'))->assertSee('Sistemas de Informação')->assertSee('Enfermagem');
    }

    public function test_dois_cursos_podem_ficar_sem_sigla(): void
    {
        $this->actingAsAdministrator();

        $this->post(route('admin.courses.store'), ['name' => 'Direito', 'acronym' => ''])->assertSessionHasNoErrors();
        $this->post(route('admin.courses.store'), ['name' => 'Medicina', 'acronym' => ''])->assertSessionHasNoErrors();

        $this->assertSame(2, Course::whereNull('acronym')->count());
    }

    public function test_curso_exige_nome_e_nao_aceita_duplicado(): void
    {
        $course = Course::factory()->create(['name' => 'Direito', 'acronym' => 'DIR']);
        $this->actingAsAdministrator();

        $this->post(route('admin.courses.store'), [])->assertSessionHasErrors(['name' => 'Preencha o campo nome.']);
        $this->post(route('admin.courses.store'), ['name' => $course->name])->assertSessionHasErrors('name');
        $this->post(route('admin.courses.store'), ['name' => 'Outro', 'acronym' => 'dir'])->assertSessionHasErrors('acronym');
    }

    public function test_administrador_edita_curso_mantendo_o_nome(): void
    {
        $course = Course::factory()->create(['name' => 'Direito']);
        $this->actingAsAdministrator();

        $this->get(route('admin.courses.edit', $course))->assertOk()->assertSee('Direito');
        $this->put(route('admin.courses.update', $course), ['name' => 'Direito', 'acronym' => 'DIR'])
            ->assertSessionHasNoErrors();

        $this->assertSame('DIR', $course->fresh()->acronym);
    }

    public function test_administrador_inativa_e_reativa_curso(): void
    {
        $course = Course::factory()->create();
        $this->actingAsAdministrator();

        $this->patch(route('admin.courses.status', $course), ['is_active' => '0'])->assertSessionHas('status', 'Curso inativado.');
        $this->assertFalse($course->fresh()->is_active);

        $this->patch(route('admin.courses.status', $course), ['is_active' => '1'])->assertSessionHas('status', 'Curso ativado.');
        $this->assertTrue($course->fresh()->is_active);
    }

    public function test_nao_existe_exclusao_de_curso(): void
    {
        $course = Course::factory()->create();

        $this->actingAsAdministrator()->delete("/admin/cursos/{$course->id}")->assertMethodNotAllowed();

        $this->assertModelExists($course);
    }

    public function test_busca_filtra_por_nome_ou_sigla(): void
    {
        Course::factory()->create(['name' => 'Direito', 'acronym' => 'DIR']);
        Course::factory()->create(['name' => 'Enfermagem', 'acronym' => 'ENF']);

        $this->actingAsAdministrator()->get(route('admin.courses.index', ['busca' => 'enf']))
            ->assertSee('Enfermagem')->assertDontSee('Direito');
    }

    public function test_paginacao_aparece_em_portugues(): void
    {
        Course::factory()->count(16)->create();

        $this->actingAsAdministrator()->get(route('admin.courses.index'))->assertOk()->assertSee('Mostrando')->assertSee('Próxima');
    }

    public function test_estudante_nao_acessa_a_gestao_de_cursos(): void
    {
        $course = Course::factory()->create();
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.courses.index'))->assertForbidden()->assertSee('Acesso negado');
        $this->get(route('admin.courses.create'))->assertForbidden();
        $this->post(route('admin.courses.store'), ['name' => 'Novo'])->assertForbidden();
        $this->get(route('admin.courses.edit', $course))->assertForbidden();
        $this->put(route('admin.courses.update', $course), ['name' => 'Novo'])->assertForbidden();
        $this->patch(route('admin.courses.status', $course), ['is_active' => '0'])->assertForbidden();

        $this->assertTrue($course->fresh()->is_active);
        $this->assertDatabaseMissing('courses', ['name' => 'Novo']);
    }
}
