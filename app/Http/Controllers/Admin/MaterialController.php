<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MaterialType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MaterialRequest;
use App\Http\Requests\Admin\StatusRequest;
use App\Models\Material;
use App\Models\Subject;
use App\Services\MaterialService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function __construct(private readonly MaterialService $materials) {}

    public function index(Subject $subject): View
    {
        Gate::authorize('viewAny', Material::class);

        return view('admin.materials.index', [
            'subject' => $subject->load('course'),
            'materials' => $subject->materials()->get(),
        ]);
    }

    public function create(Subject $subject): View
    {
        Gate::authorize('create', Material::class);

        return view('admin.materials.form', [
            'subject' => $subject,
            'material' => new Material,
            'types' => MaterialType::cases(),
        ]);
    }

    public function store(MaterialRequest $request, Subject $subject): RedirectResponse
    {
        $this->materials->create($subject, $request->validated());

        return $this->toList($subject)->with('status', 'Material cadastrado.');
    }

    public function edit(Material $material): View
    {
        Gate::authorize('update', $material);

        return view('admin.materials.form', [
            'subject' => $material->subject,
            'material' => $material,
            'types' => [$material->type],
        ]);
    }

    public function update(MaterialRequest $request, Material $material): RedirectResponse
    {
        $this->materials->update($material, $request->validated());

        return $this->toList($material->subject)->with('status', 'Material atualizado.');
    }

    public function updateStatus(StatusRequest $request, Material $material): RedirectResponse
    {
        Gate::authorize('update', $material);

        $this->materials->changeStatus($material, $request->isActive());

        return $this->toList($material->subject)
            ->with('status', $material->is_active ? 'Material ativado.' : 'Material inativado.');
    }

    public function move(Request $request, Material $material): RedirectResponse
    {
        Gate::authorize('update', $material);

        $data = $request->validate(['direction' => ['required', 'string', Rule::in(['up', 'down'])]]);
        $this->materials->move($material, $data['direction'] === 'up');

        return $this->toList($material->subject)->with('status', 'Ordem dos materiais atualizada.');
    }

    private function toList(Subject $subject): RedirectResponse
    {
        return redirect()->route('admin.subjects.materials.index', $subject);
    }
}
