<?php

namespace Tests\Feature\Console;

use App\Models\Course;
use App\Models\Subject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterCurriculumTest extends TestCase
{
    use RefreshDatabase;

    private const COMMAND = 'studyspace:cadastrar-grade sistemas-de-informacao';

    private const QUESTION = 'Cadastrar estas disciplinas?';

    public function test_comando_cadastra_o_curso_e_as_disciplinas_da_grade(): void
    {
        $this->artisan(self::COMMAND)
            ->expectsOutput('Sistemas de Informação: 52 disciplinas cadastradas.')
            ->assertSuccessful();

        $course = Course::sole();
        $this->assertSame(['Sistemas de Informação', null, true], [$course->name, $course->acronym, $course->is_active]);

        $terms = $course->subjects()->get()->groupBy('term')->sortKeys();
        $this->assertSame(
            [1 => 6, 2 => 6, 3 => 7, 4 => 7, 5 => 7, 6 => 6, 7 => 6, 8 => 7],
            $terms->map->count()->all(),
        );
        $this->assertSame(
            [1 => 400, 2 => 400, 3 => 480, 4 => 480, 5 => 480, 6 => 480, 7 => 440, 8 => 360],
            $terms->map(fn ($subjects) => (int) $subjects->sum('workload_hours'))->all(),
        );

        $subject = $course->subjects()->where('name', 'Estruturas de Dados II')->sole();
        $this->assertSame([4, 80, null, true], [$subject->term, $subject->workload_hours, $subject->code, $subject->is_active]);
    }

    public function test_repetir_o_comando_nao_altera_nada(): void
    {
        $this->artisan(self::COMMAND)->assertSuccessful();
        $before = [Course::all()->toArray(), Subject::orderBy('id')->get()->toArray()];

        $this->travel(1)->hour();
        $this->artisan(self::COMMAND)
            ->expectsOutput('Sistemas de Informação já tem todas as disciplinas da grade. Nada foi alterado.')
            ->assertSuccessful();

        $this->assertSame($before, [Course::all()->toArray(), Subject::orderBy('id')->get()->toArray()]);
    }

    public function test_curso_existente_sem_disciplinas_e_aproveitado(): void
    {
        $course = Course::factory()->create(['name' => 'SISTEMAS DE INFORMACAO', 'acronym' => 'BSI']);
        $other = Subject::factory()->create(['name' => 'Lógica']);

        $this->artisan(self::COMMAND)->assertSuccessful();

        $this->assertSame(2, Course::count());
        $this->assertSame(['SISTEMAS DE INFORMACAO', 'BSI'], [$course->refresh()->name, $course->acronym]);
        $this->assertSame(52, $course->subjects()->count());
        $this->assertSame(1, $other->course->subjects()->count());
    }

    public function test_disciplinas_existentes_sao_preservadas(): void
    {
        $course = Course::factory()->create(['name' => 'Sistemas de Informação']);
        $edited = Subject::factory()->for($course)->inactive()->create([
            'name' => 'logica', 'code' => 'LOG', 'term' => 2, 'workload_hours' => 60,
        ]);
        $before = $edited->refresh()->toArray();

        $this->artisan(self::COMMAND)
            ->expectsConfirmation(self::QUESTION, 'yes')
            ->expectsOutput('Sistemas de Informação: 51 disciplinas cadastradas.')
            ->assertSuccessful();

        $this->assertSame($before, $edited->refresh()->toArray());
        $this->assertSame(52, $course->subjects()->count());
    }

    public function test_disciplina_renomeada_so_volta_com_confirmacao(): void
    {
        $this->artisan(self::COMMAND)->assertSuccessful();
        Subject::where('name', 'Lógica')->sole()->update(['name' => 'Lógica Matemática']);

        $this->artisan(self::COMMAND)
            ->expectsOutput('- Lógica (1º período)')
            ->expectsConfirmation(self::QUESTION, 'no')
            ->expectsOutput('Nada foi alterado.')
            ->assertSuccessful();

        $this->assertSame(52, Subject::count());
    }

    public function test_curso_inativo_nao_recebe_a_grade(): void
    {
        Course::factory()->inactive()->create(['name' => 'Sistemas de Informação']);

        $this->artisan(self::COMMAND)->assertFailed();

        $this->assertSame(0, Subject::count());
    }

    public function test_grade_inexistente_e_recusada(): void
    {
        $this->artisan('studyspace:cadastrar-grade ../../composer')
            ->expectsOutput('Grades disponíveis: sistemas-de-informacao.')
            ->assertFailed();

        $this->assertSame(0, Course::count());
    }
}
