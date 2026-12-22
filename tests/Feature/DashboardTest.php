<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_estudante_ve_somente_disciplinas_ativas_do_proprio_curso(): void
    {
        $law = Course::factory()->create(['name' => 'Direito']);
        $systems = Course::factory()->create(['name' => 'Sistemas de Informação']);
        Subject::factory()->for($law)->create(['name' => 'Direito Penal', 'term' => 2]);
        Subject::factory()->for($law)->inactive()->create(['name' => 'Direito Romano']);
        Subject::factory()->for($systems)->create(['name' => 'Estrutura de Dados']);

        $this->actingAs(User::factory()->for($law)->create())->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Direito Penal')
            ->assertSee('2º período')
            ->assertDontSee('Direito Romano')
            ->assertDontSee('Estrutura de Dados')
            ->assertDontSee('Usuários');
    }

    public function test_disciplinas_aparecem_por_periodo_e_sem_periodo_no_fim(): void
    {
        $course = Course::factory()->create();
        Subject::factory()->for($course)->create(['term' => null]);
        Subject::factory()->for($course)->create(['term' => 3]);
        Subject::factory()->for($course)->create(['term' => 1]);

        $this->actingAs(User::factory()->for($course)->create())->get(route('dashboard'))
            ->assertSeeInOrder(['1º período', '3º período', 'Sem período']);
    }

    public function test_estudante_de_curso_inativo_e_avisado(): void
    {
        $course = Course::factory()->inactive()->create();

        $this->actingAs(User::factory()->for($course)->create())->get(route('dashboard'))
            ->assertOk()->assertSee('Este curso está inativo');
    }

    public function test_administrador_ve_os_totais_ativos(): void
    {
        Course::factory()->count(2)->create();
        Course::factory()->inactive()->create();

        $this->actingAs(User::factory()->administrator()->create())->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('activeCourses', 2)
            ->assertViewHas('activeUsers', 1)
            ->assertSee('2 cursos')
            ->assertSee('1 usuário')
            ->assertSee(route('admin.users.index'));
    }

    public function test_painel_do_administrador_resume_a_grade_de_cada_curso(): void
    {
        $course = Course::factory()->create(['name' => 'Direito']);
        Subject::factory()->for($course)->create(['term' => 1]);
        Subject::factory()->for($course)->create(['term' => 2]);
        Subject::factory()->for($course)->inactive()->create(['term' => 3]);
        Course::factory()->create(['name' => 'Medicina']);

        $this->actingAs(User::factory()->administrator()->create())->get(route('dashboard'))
            ->assertSeeInOrder(['Direito', '2 disciplinas', 'em 2 períodos', 'Medicina', 'Nenhuma disciplina ativa']);
    }

    public function test_painel_do_administrador_orienta_quando_nao_ha_curso(): void
    {
        $this->actingAs(User::factory()->administrator()->create())->get(route('dashboard'))
            ->assertSee('Comece pelo primeiro curso')
            ->assertSee(route('admin.courses.create'));
    }

    public function test_grade_mostra_a_carga_horaria_de_cada_periodo(): void
    {
        $course = Course::factory()->create();
        Subject::factory()->for($course)->create(['term' => 1, 'workload_hours' => 80]);
        Subject::factory()->for($course)->create(['term' => 1, 'workload_hours' => 60]);
        Subject::factory()->for($course)->create(['term' => 2, 'workload_hours' => null]);

        $this->actingAs(User::factory()->for($course)->create())->get(route('dashboard'))
            ->assertSeeInOrder(['3 disciplinas', 'em 2 períodos', '140 horas no total', '1º período', '140 h', '2º período', 'Sem carga horária']);
    }

    public function test_estudante_sem_disciplinas_ve_a_grade_vazia(): void
    {
        $this->actingAs(User::factory()->create())->get(route('dashboard'))->assertSee('A grade ainda está vazia');
    }

    public function test_nome_do_usuario_e_escapado(): void
    {
        $this->actingAs(User::factory()->create(['name' => '<script>alert(1)</script>']))->get(route('dashboard'))
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
