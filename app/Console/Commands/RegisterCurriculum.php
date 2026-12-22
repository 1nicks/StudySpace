<?php

namespace App\Console\Commands;

use App\Services\CurriculumService;
use Illuminate\Console\Command;

class RegisterCurriculum extends Command
{
    /**
     * @var string
     */
    protected $signature = 'studyspace:cadastrar-grade {grade : Nome do arquivo em database/grades, sem .json}';

    /**
     * @var string
     */
    protected $description = 'Cadastra um curso e as disciplinas da grade curricular';

    public function handle(CurriculumService $curricula): int
    {
        $grade = $this->argument('grade');

        if (! in_array($grade, $curricula->available(), true)) {
            $this->error("Grade não encontrada: {$grade}.");
            $this->line('Grades disponíveis: '.implode(', ', $curricula->available()).'.');

            return self::FAILURE;
        }

        ['name' => $name, 'subjects' => $subjects] = $curricula->load($grade);

        $course = $curricula->findCourse($name);
        $missing = $course ? $curricula->missingSubjects($course, $subjects) : $subjects;

        if ($missing === []) {
            $this->info("{$course->name} já tem todas as disciplinas da grade. Nada foi alterado.");

            return self::SUCCESS;
        }

        if ($course && ! $course->is_active) {
            $this->error("O curso {$course->name} está inativo e não recebe disciplinas novas. Reative o curso e tente de novo.");

            return self::FAILURE;
        }

        // Uma disciplina renomeada na plataforma parece nova aqui, então quem executa confere antes.
        if ($course?->subjects()->exists()) {
            $this->line("{$course->name} já tem disciplinas. Estas ainda não estão no curso:");

            foreach ($missing as $subject) {
                $this->line("- {$subject['name']} ({$subject['term']}º período)");
            }

            if (! $this->confirm('Cadastrar estas disciplinas?')) {
                $this->line('Nada foi alterado.');

                return self::SUCCESS;
            }
        }

        $course = $curricula->register($course, $name, $missing);

        $this->info("{$course->name}: ".count($missing).' disciplinas cadastradas.');

        return self::SUCCESS;
    }
}
