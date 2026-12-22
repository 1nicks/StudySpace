<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\StudyItem;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Quantos cursos o painel do administrador mostra antes do link para todos.
     */
    private const OVERVIEW_COURSES = 8;

    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdministrator()) {
            return view('dashboard-administrator', [
                'studySubjects' => $this->studySubjectsOutsideCourse($user),
                'courses' => Course::active()
                    ->with(['subjects' => fn ($query) => $query->active()->select('id', 'course_id', 'term')])
                    ->orderBy('name')
                    ->limit(self::OVERVIEW_COURSES)
                    ->get(),
                'activeCourses' => Course::active()->count(),
                'activeSubjects' => Subject::active()->count(),
                'activeUsers' => User::where('is_active', true)->count(),
            ]);
        }

        // O estudante vê somente as disciplinas ativas do próprio curso.
        return view('dashboard-student', [
            'course' => $user->course,
            'studySubjects' => $this->studySubjectsOutsideCourse($user),
            'subjectsByTerm' => $user->course
                ? $user->course->subjects()->active()
                    ->withCount(['materials' => fn ($query) => $query->active()])
                    ->orderByRaw('term is null')->orderBy('term')->orderBy('name')->get()
                    ->groupBy(fn (Subject $subject) => $subject->term ?? 0)
                : collect(),
            'statuses' => $user->enrollments()->pluck('status', 'subject_id'),
        ]);
    }

    /**
     * Disciplinas em que a pessoa guardou itens e que não abrem mais pela grade,
     * porque ela mudou de curso ou de perfil ou porque a disciplina foi inativada.
     *
     * @return Collection<int, Subject>
     */
    private function studySubjectsOutsideCourse(User $user): Collection
    {
        return Subject::query()
            ->whereIn('id', StudyItem::withTrashed()->whereBelongsTo($user, 'owner')->select('subject_id'))
            ->orderBy('name')
            ->get()
            ->reject(fn (Subject $subject) => $user->can('create', [StudyItem::class, $subject]));
    }
}
