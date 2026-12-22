<?php

namespace Tests\Feature;

use App\Enums\EnrollmentStatus;
use App\Enums\UserRole;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Subject;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProgressTest extends TestCase
{
    use RefreshDatabase;

    private function mark(Subject $subject, EnrollmentStatus $status): TestResponse
    {
        return $this->patch(route('enrollments.update', $subject), ['status' => $status->value]);
    }

    /**
     * Trecho da grade que mostra a disciplina.
     */
    private function block(TestResponse $response, Subject $subject): string
    {
        $html = $response->assertOk()->getContent();

        $this->assertSame(1, preg_match('/<li class="([^"]*)"\s+id="disciplina-'.$subject->id.'".*?<\/li>/su', $html, $block));

        return $block[0];
    }

    public function test_estudante_marca_disciplina_como_concluida(): void
    {
        $student = User::factory()->create();
        $subject = Subject::factory()->for($student->course)->create(['name' => 'Algoritmos']);

        $this->actingAs($student);
        $this->mark($subject, EnrollmentStatus::Completed)
            ->assertRedirect(route('dashboard')."#disciplina-{$subject->id}")
            ->assertSessionHas('status', 'Algoritmos marcada como concluída.');

        $enrollment = Enrollment::sole();
        $this->assertTrue($enrollment->user->is($student));
        $this->assertTrue($enrollment->subject->is($subject));
        $this->assertSame(EnrollmentStatus::Completed, $enrollment->status);
    }

    /**
     * @return array<string, array{EnrollmentStatus, EnrollmentStatus}>
     */
    public static function transitions(): array
    {
        $transitions = [];

        foreach (EnrollmentStatus::cases() as $from) {
            foreach (EnrollmentStatus::cases() as $to) {
                $transitions["{$from->value} para {$to->value}"] = [$from, $to];
            }
        }

        return $transitions;
    }

    #[DataProvider('transitions')]
    public function test_qualquer_situacao_pode_virar_qualquer_outra(EnrollmentStatus $from, EnrollmentStatus $to): void
    {
        $student = User::factory()->create();
        $subject = Subject::factory()->for($student->course)->create();
        $this->actingAs($student);

        $this->mark($subject, $from)->assertSessionHasNoErrors();
        $this->mark($subject, $to)->assertSessionHasNoErrors();

        // Desmarcar atualiza a linha, sem apagar nem duplicar.
        $this->assertSame($to, Enrollment::sole()->status);
    }

    public function test_estudante_marca_disciplinas_de_qualquer_periodo_em_qualquer_ordem(): void
    {
        $student = User::factory()->create();
        [$first, $third, $eighth, $open] = array_map(
            fn (?int $term) => Subject::factory()->for($student->course)->create(['term' => $term]),
            [1, 3, 8, null],
        );
        $this->actingAs($student);

        $this->mark($eighth, EnrollmentStatus::Completed)->assertSessionHasNoErrors();
        $this->mark($third, EnrollmentStatus::InProgress)->assertSessionHasNoErrors();
        $this->mark($open, EnrollmentStatus::InProgress)->assertSessionHasNoErrors();
        $this->mark($first, EnrollmentStatus::InProgress)->assertSessionHasNoErrors();

        $this->assertSame(3, $student->enrollments()->where('status', EnrollmentStatus::InProgress)->count());
        $this->assertSame(1, $student->enrollments()->where('status', EnrollmentStatus::Completed)->count());
    }

    public function test_painel_reune_as_disciplinas_em_andamento_de_periodos_diferentes(): void
    {
        $student = User::factory()->create();
        $late = Subject::factory()->for($student->course)->create(['name' => 'Gestão de Projetos', 'term' => 6, 'workload_hours' => 40]);
        $early = Subject::factory()->for($student->course)->create(['name' => 'Cálculo I', 'term' => 2, 'workload_hours' => 60]);
        Subject::factory()->for($student->course)->create(['name' => 'Estatística', 'term' => 3]);
        Enrollment::factory()->for($student)->for($late)->create();
        Enrollment::factory()->for($student)->for($early)->create();

        $response = $this->actingAs($student)->get(route('dashboard'))->assertOk();

        $this->assertSame(1, preg_match('/<section class="current".*?<\/section>/su', $response->getContent(), $current));
        $this->assertMatchesRegularExpression('/Cursando agora.*100 h.*#disciplina-'.$early->id.'".*Cálculo I.*2º período.*#disciplina-'.$late->id.'".*Gestão de Projetos.*6º período/su', $current[0]);
        $this->assertStringNotContainsString('Estatística', $current[0]);
    }

    public function test_painel_sem_disciplina_em_andamento_nao_mostra_a_lista(): void
    {
        $student = User::factory()->create();
        Subject::factory()->for($student->course)->create();

        $this->actingAs($student)->get(route('dashboard'))->assertOk()
            ->assertSee('Concluídas: 0 de 1 disciplina, 0 de 60 horas')
            ->assertDontSee('Cursando agora');
    }

    public function test_painel_soma_disciplinas_e_horas_concluidas(): void
    {
        $student = User::factory()->create();
        $subjects = array_map(
            fn (?int $hours) => Subject::factory()->for($student->course)->create(['workload_hours' => $hours]),
            [80, 60, null, 40],
        );

        foreach (array_slice($subjects, 0, 3) as $subject) {
            Enrollment::factory()->for($student)->for($subject)->completed()->create();
        }

        $this->actingAs($student)->get(route('dashboard'))->assertSee('Concluídas: 3 de 4 disciplinas, 140 de 180 horas');
    }

    public function test_bloco_diz_a_situacao_em_texto_e_no_botao(): void
    {
        $student = User::factory()->create();
        $subject = Subject::factory()->for($student->course)->create(['name' => 'Algoritmos']);
        $this->actingAs($student);

        $block = $this->block($this->get(route('dashboard')), $subject);
        $this->assertStringContainsString('<span class="grade-state"></span>', $block);
        $this->assertStringContainsString('value="in_progress" data-mark="in_progress" aria-pressed="false"', $block);
        $this->assertStringContainsString('value="completed" data-mark="completed" aria-pressed="false"', $block);
        $this->assertStringContainsString('Cursando: Algoritmos', $block);
        $this->assertStringContainsString('Concluída: Algoritmos', $block);

        $this->mark($subject, EnrollmentStatus::Completed);

        // O botão marcado passa a desfazer, e o outro continua trocando a situação.
        $block = $this->block($this->get(route('dashboard')), $subject);
        $this->assertStringContainsString('is-completed', $block);
        $this->assertStringContainsString('<span class="grade-state">Concluída</span>', $block);
        $this->assertStringContainsString('value="in_progress" data-mark="in_progress" aria-pressed="false"', $block);
        $this->assertStringContainsString('value="not_taken" data-mark="completed" aria-pressed="true"', $block);
    }

    public function test_marcacao_de_um_estudante_nao_aparece_para_outro(): void
    {
        $student = User::factory()->create();
        $colleague = User::factory()->for($student->course)->create();
        $subject = Subject::factory()->for($student->course)->create();
        $enrollment = Enrollment::factory()->for($student)->for($subject)->completed()->create();

        $this->actingAs($colleague);
        $this->assertStringContainsString('is-not_taken', $this->block($this->get(route('dashboard')), $subject));

        // O dono da marcação vem da sessão, nunca da requisição.
        $this->patch(route('enrollments.update', $subject), ['status' => 'in_progress', 'user_id' => $student->id])
            ->assertSessionHasNoErrors();

        $this->assertSame(EnrollmentStatus::Completed, $enrollment->fresh()->status);
        $this->assertSame(EnrollmentStatus::InProgress, $colleague->enrollments()->sole()->status);
    }

    public function test_estudante_nao_marca_disciplina_de_outro_curso_nem_inativa(): void
    {
        $student = User::factory()->create();
        $this->actingAs($student);

        $this->mark(Subject::factory()->create(), EnrollmentStatus::Completed)->assertForbidden();
        $this->mark(Subject::factory()->for($student->course)->inactive()->create(), EnrollmentStatus::Completed)->assertForbidden();

        $this->assertDatabaseEmpty('enrollments');
    }

    public function test_administrador_e_visitante_nao_marcam(): void
    {
        $subject = Subject::factory()->create();

        $this->mark($subject, EnrollmentStatus::Completed)->assertRedirect(route('login'));

        $this->actingAs(User::factory()->administrator()->create());
        $this->mark($subject, EnrollmentStatus::Completed)->assertForbidden();

        $this->assertDatabaseEmpty('enrollments');
    }

    public function test_situacao_invalida_e_recusada(): void
    {
        $student = User::factory()->create();
        $enrollment = Enrollment::factory()->for($student)->for(Subject::factory()->for($student->course))->create();
        $this->actingAs($student);

        foreach ([[], ['status' => 'aprovada'], ['status' => ['completed']]] as $data) {
            $this->patch(route('enrollments.update', $enrollment->subject), $data)->assertSessionHasErrors('status');
        }

        $this->assertSame(EnrollmentStatus::InProgress, $enrollment->fresh()->status);
    }

    public function test_disciplina_inativada_sai_do_progresso_e_a_marcacao_volta_ao_reativar(): void
    {
        $student = User::factory()->create();
        Subject::factory()->for($student->course)->create();
        $subject = Subject::factory()->for($student->course)->create();
        Enrollment::factory()->for($student)->for($subject)->completed()->create();
        $administrator = User::factory()->administrator()->create();

        $this->actingAs($administrator)->patch(route('admin.subjects.status', $subject), ['is_active' => '0']);
        $this->actingAs($student)->get(route('dashboard'))->assertSee('Concluídas: 0 de 1 disciplina,');

        $this->actingAs($administrator)->patch(route('admin.subjects.status', $subject), ['is_active' => '1']);
        $this->actingAs($student)->get(route('dashboard'))->assertSee('Concluídas: 1 de 2 disciplinas,');
    }

    public function test_trocar_de_curso_guarda_as_marcacoes_do_anterior(): void
    {
        $student = User::factory()->create();
        $previous = $student->course;
        $subject = Subject::factory()->for($previous)->create(['name' => 'Algoritmos']);
        Enrollment::factory()->for($student)->for($subject)->create();
        $next = Course::factory()->create();
        Subject::factory()->for($next)->create();

        $moveTo = fn (Course $course) => app(UserService::class)->update($student, [
            'name' => $student->name, 'email' => $student->email, 'role' => UserRole::Student->value, 'course_id' => $course->id,
        ]);

        $moveTo($next);
        $this->actingAs($student->fresh())->get(route('dashboard'))->assertOk()
            ->assertDontSee('Algoritmos')->assertDontSee('Cursando agora');

        $moveTo($previous);
        $this->actingAs($student->fresh())->get(route('dashboard'))->assertSeeInOrder(['Cursando agora', 'Algoritmos']);
    }

    public function test_estudante_de_curso_inativo_continua_marcando(): void
    {
        $student = User::factory()->for(Course::factory()->inactive())->create();
        $subject = Subject::factory()->for($student->course)->create();

        $this->actingAs($student);
        $this->mark($subject, EnrollmentStatus::Completed)->assertSessionHasNoErrors();

        $this->assertSame(EnrollmentStatus::Completed, $student->enrollments()->sole()->status);
    }

    public function test_grades_publicas_nao_tem_marcacao(): void
    {
        foreach (['home', 'login'] as $route) {
            $this->get(route($route))->assertOk()
                ->assertSee('grade-block', false)
                ->assertDontSee('data-progress-form', false);
        }
    }

    public function test_banco_impede_marcacao_duplicada(): void
    {
        $enrollment = Enrollment::factory()->create();

        $this->expectException(QueryException::class);

        Enrollment::factory()->for($enrollment->user)->for($enrollment->subject)->create();
    }
}
