<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CourseRequest;
use App\Http\Requests\Admin\StatusRequest;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Course::class);

        $search = $request->string('busca')->trim()->toString();

        $courses = Course::query()
            ->withCount(['subjects', 'users'])
            ->when($search !== '', fn ($query) => $query->where(
                fn ($query) => $query->whereLike('name', "%{$search}%")->orWhereLike('acronym', "%{$search}%")
            ))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.courses.index', compact('courses', 'search'));
    }

    public function create(): View
    {
        Gate::authorize('create', Course::class);

        return view('admin.courses.form', ['course' => new Course]);
    }

    public function store(CourseRequest $request): RedirectResponse
    {
        Course::create($request->validated());

        return redirect()->route('admin.courses.index')->with('status', 'Curso cadastrado.');
    }

    public function edit(Course $course): View
    {
        Gate::authorize('update', $course);

        return view('admin.courses.form', compact('course'));
    }

    public function update(CourseRequest $request, Course $course): RedirectResponse
    {
        $course->update($request->validated());

        return redirect()->route('admin.courses.index')->with('status', 'Curso atualizado.');
    }

    public function updateStatus(StatusRequest $request, Course $course): RedirectResponse
    {
        Gate::authorize('update', $course);

        $course->is_active = $request->isActive();
        $course->save();

        return back()->with('status', $course->is_active ? 'Curso ativado.' : 'Curso inativado.');
    }
}
