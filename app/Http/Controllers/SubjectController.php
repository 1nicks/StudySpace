<?php

namespace App\Http\Controllers;

use App\Models\StudyItem;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SubjectController extends Controller
{
    /**
     * Página da disciplina para o estudante, com os materiais ativos e os itens dele.
     */
    public function show(Request $request, Subject $subject): View
    {
        Gate::authorize('view', $subject);

        return view('subjects.show', [
            'subject' => $subject,
            'materials' => $subject->materials()->active()->get(),
            'items' => StudyItem::listFor($request->user(), $subject),
            'removedCount' => StudyItem::removedBy($request->user(), $subject)->count(),
            'lastTerm' => (int) $subject->course->subjects()->active()->max('term'),
        ]);
    }
}
