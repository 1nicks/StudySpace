<?php

namespace App\Services;

use App\Http\Requests\Admin\CourseRequest;
use App\Http\Requests\Admin\SubjectRequest;
use App\Models\Course;
use App\Models\Subject;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * Cadastra um curso e as disciplinas a partir das grades de `database/grades`.
 */
class CurriculumService
{
    /**
     * @return list<string>
     */
    public function available(): array
    {
        return array_map(
            fn (string $path) => pathinfo($path, PATHINFO_FILENAME),
            File::glob(database_path('grades/*.json')),
        );
    }

    /**
     * @return array{name: string, subjects: list<array{name: string, term: int, workload_hours: int}>}
     */
    public function load(string $grade): array
    {
        $data = File::json(database_path("grades/{$grade}.json"), JSON_THROW_ON_ERROR);
        $subjects = [];

        foreach ($data['terms'] as $term => $items) {
            foreach ($items as $item) {
                $subjects[] = [...$item, 'term' => (int) $term];
            }
        }

        return ['name' => $data['name'], 'subjects' => $subjects];
    }

    public function findCourse(string $name): ?Course
    {
        return Course::all()->first(fn (Course $course) => $this->sameName($course->name, $name));
    }

    /**
     * Disciplinas da grade que o curso ainda não tem, ativas ou inativas.
     *
     * @param  list<array{name: string, term: int, workload_hours: int}>  $subjects
     * @return list<array{name: string, term: int, workload_hours: int}>
     */
    public function missingSubjects(Course $course, array $subjects): array
    {
        $existing = $course->subjects()->pluck('name');

        return array_values(array_filter(
            $subjects,
            fn (array $subject) => ! $existing->contains(fn (string $name) => $this->sameName($name, $subject['name'])),
        ));
    }

    /**
     * Só cria registros. Curso e disciplinas que já existem não mudam.
     *
     * @param  list<array{name: string, term: int, workload_hours: int}>  $subjects
     */
    public function register(?Course $course, string $courseName, array $subjects): Course
    {
        return DB::transaction(function () use ($course, $courseName, $subjects) {
            $course ??= Course::create($this->validate(CourseRequest::class, ['name' => $courseName]));

            foreach ($subjects as $subject) {
                Subject::create($this->validate(SubjectRequest::class, [...$subject, 'course_id' => $course->id]));
            }

            return $course;
        });
    }

    /**
     * Aplica as mesmas regras dos formulários de cadastro.
     *
     * @param  class-string<FormRequest>  $request
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function validate(string $request, array $data): array
    {
        return Validator::make($data, $request::create('/', 'POST', $data)->rules())->validate();
    }

    /**
     * Ignora acentos, maiúsculas e espaços repetidos, como a collation do MariaDB.
     */
    private function sameName(string $first, string $second): bool
    {
        $normalize = fn (string $name) => Str::lower(Str::ascii(Str::squish($name)));

        return $normalize($first) === $normalize($second);
    }
}
