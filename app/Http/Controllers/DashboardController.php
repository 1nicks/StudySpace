<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Subject;
use App\Models\User;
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
            'subjectsByTerm' => $user->course
                ? $user->course->subjects()->active()
                    ->withCount(['materials' => fn ($query) => $query->active()])
                    ->orderByRaw('term is null')->orderBy('term')->orderBy('name')->get()
                    ->groupBy(fn (Subject $subject) => $subject->term ?? 0)
                : collect(),
            'statuses' => $user->enrollments()->pluck('status', 'subject_id'),
        ]);
    }
}
