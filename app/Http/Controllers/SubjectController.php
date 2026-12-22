<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SubjectController extends Controller
{
    /**
     * Página da disciplina para o estudante, com os materiais ativos.
     */
    public function show(Subject $subject): View
    {
        Gate::authorize('view', $subject);

        return view('subjects.show', [
            'subject' => $subject,
            'materials' => $subject->materials()->active()->get(),
            'lastTerm' => (int) $subject->course->subjects()->active()->max('term'),
        ]);
    }
}
