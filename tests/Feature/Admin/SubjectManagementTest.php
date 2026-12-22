<?php

namespace Tests\Feature\Admin;

use App\Models\Course;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubjectManagementTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdministrator(): static
    {
        return $this->actingAs(User::factory()->administrator()->create());
    }

    public function test_administrador_cadastra_disciplina_em_um_curso(): void
    {
        $course = Course::factory()->create();

        $this->actingAsAdministrator()->post(route('admin.subjects.store'), [
            'course_id' => $course->id, 'name' => 'Cálculo I', 'code' => 'cal1', 'term' => '1', 'workload_hours' => '60',
        ])->assertRedirect(route('admin.subjects.index', ['curso' => $course->id]));

        $subject = Subject::sole();
        $this->assertTrue($subject->course->is($course));
        $this->assertSame(['CAL1', 1, 60, true], [$subject->code, $subject->term, $subject->workload_hours, $subject->is_active]);
    }

    public function test_cursos_diferentes_podem_ter_disciplinas_com_o_mesmo_nome_e_codigo(): void
    {
        [$first, $second] = Course::factory()->count(2)->create();
        $this->actingAsAdministrator();

        foreach ([$first, $second] as $course) {
            $this->post(route('admin.subjects.store'), ['course_id' => $course->id, 'name' => 'Estatística', 'code' => 'EST'])
                ->assertSessionHasNoErrors();
        }

        $this->assertSame(1, $first->subjects()->count());
        $this->assertSame(1, $second->subjects()->count());
    }

    public function test_nome_e_codigo_nao_se_repetem_no_mesmo_curso(): void
    {
        $subject = Subject::factory()->create(['name' => 'Estatística', 'code' => 'EST']);

        $this->actingAsAdministrator()->post(route('admin.subjects.store'), [
            'course_id' => $subject->course_id, 'name' => 'Estatística', 'code' => 'est',
        ])->assertSessionHasErrors(['name', 'code']);
    }

    public function test_disciplina_valida_os_campos(): void
    {
        $this->actingAsAdministrator();

        $this->post(route('admin.subjects.store'), [])->assertSessionHasErrors(['course_id', 'name']);
        $this->post(route('admin.subjects.store'), [
            'course_id' => 999999, 'name' => 'X', 'term' => '0', 'workload_hours' => 'muitas',
        ])->assertSessionHasErrors(['course_id', 'term', 'workload_hours']);
    }

    public function test_curso_inativo_nao_recebe_disciplina_nova(): void
    {
        $course = Course::factory()->inactive()->create();

        $this->actingAsAdministrator()->post(route('admin.subjects.store'), ['course_id' => $course->id, 'name' => 'Nova'])
            ->assertSessionHasErrors('course_id');
    }

    public function test_disciplina_de_curso_inativo_ainda_pode_ser_editada(): void
    {
        $subject = Subject::factory()->for(Course::factory()->inactive())->create();
        $this->actingAsAdministrator();

        $this->get(route('admin.subjects.edit', $subject))->assertOk()->assertSee($subject->course->name);
        $this->put(route('admin.subjects.update', $subject), ['course_id' => $subject->course_id, 'name' => 'Corrigida'])
            ->assertSessionHasNoErrors();

        $this->assertSame('Corrigida', $subject->fresh()->name);
    }

    public function test_listagem_filtra_por_curso(): void
    {
        $subject = Subject::factory()->create(['name' => 'Anatomia']);
        Subject::factory()->create(['name' => 'Direito Penal']);

        $this->actingAsAdministrator()->get(route('admin.subjects.index', ['curso' => $subject->course_id]))
            ->assertSee('Anatomia')->assertDontSee('Direito Penal');
    }

    public function test_administrador_inativa_disciplina_sem_apagar(): void
    {
        $subject = Subject::factory()->create();
        $this->actingAsAdministrator();

        $this->patch(route('admin.subjects.status', $subject), ['is_active' => '0'])
            ->assertSessionHas('status', 'Disciplina inativada.');
        $this->assertFalse($subject->fresh()->is_active);

        $this->delete("/admin/disciplinas/{$subject->id}")->assertMethodNotAllowed();
        $this->assertModelExists($subject);
    }

    public function test_banco_impede_apagar_curso_com_disciplinas(): void
    {
        $subject = Subject::factory()->create();

        $this->expectException(QueryException::class);

        $subject->course->delete();
    }

    public function test_estudante_nao_acessa_a_gestao_de_disciplinas(): void
    {
        $subject = Subject::factory()->create();
        $this->actingAs(User::factory()->create());

        $this->get(route('admin.subjects.index'))->assertForbidden();
        $this->get(route('admin.subjects.create'))->assertForbidden();
        $this->post(route('admin.subjects.store'), ['course_id' => $subject->course_id, 'name' => 'Nova'])->assertForbidden();
        $this->get(route('admin.subjects.edit', $subject))->assertForbidden();
        $this->put(route('admin.subjects.update', $subject), ['name' => 'Nova'])->assertForbidden();
        $this->patch(route('admin.subjects.status', $subject), ['is_active' => '0'])->assertForbidden();

        $this->assertTrue($subject->fresh()->is_active);
    }
}
