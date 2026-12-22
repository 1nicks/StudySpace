<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->isAdministrator()) {
            return view('dashboard-administrator', [
                'activeCourses' => Course::active()->count(),
                'activeSubjects' => Subject::active()->count(),
                'activeUsers' => User::where('is_active', true)->count(),
            ]);
        }

        // O estudante vê somente as disciplinas ativas do próprio curso.
        return view('dashboard-student', [
            'course' => $user->course,
            'subjectsByTerm' => $user->course
                ? $user->course->subjects()->active()->orderByRaw('term is null')->orderBy('term')->orderBy('name')->get()->groupBy(
                    fn (Subject $subject) => $subject->term ?? 0
                )
                : collect(),
        ]);
    }
}
