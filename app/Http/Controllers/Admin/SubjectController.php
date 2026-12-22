<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StatusRequest;
use App\Http\Requests\Admin\SubjectRequest;
use App\Models\Course;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Subject::class);

        $search = $request->string('busca')->trim()->toString();
        $courseId = $request->integer('curso');

        $subjects = Subject::query()
            ->with('course')
            ->withCount('materials')
            ->when($courseId > 0, fn ($query) => $query->where('course_id', $courseId))
            ->when($search !== '', fn ($query) => $query->where(
                fn ($query) => $query->whereLike('name', "%{$search}%")->orWhereLike('code', "%{$search}%")
            ))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.subjects.index', [
            'subjects' => $subjects,
            'search' => $search,
            'courseId' => $courseId,
            'courses' => Course::orderBy('name')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Subject::class);

        $subject = new Subject;
        $subject->course_id = $request->integer('curso') ?: null;

        return view('admin.subjects.form', ['subject' => $subject, 'courses' => $this->selectableCourses()]);
    }

    public function store(SubjectRequest $request): RedirectResponse
    {
        $subject = Subject::create($request->validated());

        return redirect()->route('admin.subjects.index', ['curso' => $subject->course_id])
            ->with('status', 'Disciplina cadastrada.');
    }

    public function edit(Subject $subject): View
    {
        Gate::authorize('update', $subject);

        return view('admin.subjects.form', [
            'subject' => $subject,
            'courses' => $this->selectableCourses($subject->course_id),
        ]);
    }

    public function update(SubjectRequest $request, Subject $subject): RedirectResponse
    {
        $subject->update($request->validated());

        return redirect()->route('admin.subjects.index', ['curso' => $subject->course_id])
            ->with('status', 'Disciplina atualizada.');
    }

    public function updateStatus(StatusRequest $request, Subject $subject): RedirectResponse
    {
        Gate::authorize('update', $subject);

        $subject->is_active = $request->isActive();
        $subject->save();

        return back()->with('status', $subject->is_active ? 'Disciplina ativada.' : 'Disciplina inativada.');
    }

    /**
     * @return Collection<int, Course>
     */
    private function selectableCourses(?int $currentCourseId = null): Collection
    {
        return Course::active()->orWhere('id', $currentCourseId)->orderBy('name')->get();
    }
}
