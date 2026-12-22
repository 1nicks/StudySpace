<?php

namespace App\Http\Controllers\Study;

use App\Enums\StudyItemType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Study\StudyItemRequest;
use App\Models\StudyItem;
use App\Models\Subject;
use App\Services\StudyItemService;
use App\Services\StudySharingService;
use App\Support\MaterialFiles;
use App\Support\StudyArea;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudyItemController extends Controller
{
    public function __construct(
        private readonly StudyItemService $items,
        private readonly StudySharingService $sharing,
    ) {}

    /**
     * Itens que estão fora de pastas.
     */
    public function index(Request $request, Subject $subject): View
    {
        Gate::authorize('viewArea', [StudyItem::class, $subject]);

        return view('study.index', [
            'subject' => $subject,
            'items' => StudyItem::listFor($request->user(), $subject),
            'removedCount' => StudyItem::removedBy($request->user(), $subject)->count(),
        ]);
    }

    public function removed(Request $request, Subject $subject): View
    {
        Gate::authorize('viewArea', [StudyItem::class, $subject]);

        return view('study.removed', [
            'subject' => $subject,
            'items' => StudyItem::removedBy($request->user(), $subject)->latest('deleted_at')->latest('id')->get(),
        ]);
    }

    public function create(Request $request, Subject $subject): View
    {
        Gate::authorize('create', [StudyItem::class, $subject]);

        $type = StudyItemType::fromSlug($request->string('tipo')->toString()) ?? abort(404);

        return view('study.form', [
            'subject' => $subject,
            'type' => $type,
            'item' => null,
            'parentId' => $request->integer('pasta') ?: null,
            'destinations' => $this->items->destinations($request->user(), $subject, $type),
            'usedBytes' => $type === StudyItemType::Document ? $this->items->usedBytes($request->user()) : 0,
        ]);
    }

    public function store(StudyItemRequest $request, Subject $subject): RedirectResponse
    {
        $type = $request->type();
        $item = $this->items->create($request->user(), $subject, $type, $request->validated());

        return $this->backToList($item)->with('status', match ($type) {
            StudyItemType::Folder => 'Pasta criada.',
            StudyItemType::Document => 'Documento enviado.',
            StudyItemType::Note => 'Nota salva.',
        });
    }

    public function show(Request $request, StudyItem $item): View
    {
        Gate::authorize('view', $item);

        $user = $request->user();
        $isOwner = $item->user_id === $user->id;
        $path = $item->ancestors();

        if (! $isOwner) {
            // As pastas acima do que foi compartilhado são particulares do dono.
            $first = $this->sharing->firstSharedItem($user, $item);
            $path = $path->skipUntil(fn (StudyItem $folder) => $folder->is($first))->values();
        }

        return view('study.show', [
            'item' => $item,
            'isOwner' => $isOwner,
            'path' => $path,
            'items' => $item->isFolder() ? $item->children()->listed()->get() : collect(),
            // Só o dono sabe quem mais vê o item.
            'viewers' => $isOwner ? $this->sharing->grantsFor($item)->unique('user_id')->count() : 0,
            'canAdd' => $isOwner && $user->can('create', [StudyItem::class, $item->subject]),
        ]);
    }

    public function edit(Request $request, StudyItem $item): View
    {
        Gate::authorize('manage', $item);

        return view('study.form', [
            'subject' => $item->subject,
            'type' => $item->type,
            'item' => $item,
            'parentId' => $item->parent_id,
            'destinations' => $this->items->destinations($request->user(), $item->subject, $item->type, $item),
        ]);
    }

    public function update(StudyItemRequest $request, StudyItem $item): RedirectResponse
    {
        $this->items->update($item, $request->validated());

        $redirect = $item->isNote() ? redirect()->route('study.items.show', $item) : $this->backToList($item);

        return $redirect->with('status', 'Alterações salvas.');
    }

    public function remove(StudyItem $item): RedirectResponse
    {
        Gate::authorize('manage', $item);

        $this->items->remove($item);

        return $this->backToList($item)
            ->with('status', "“{$item->name}” foi para Removidos. Nada foi apagado, e você pode restaurar quando quiser.");
    }

    public function restore(StudyItem $item): RedirectResponse
    {
        Gate::authorize('restore', $item);

        $this->items->restore($item);

        return redirect()->route('study.removed', $item->subject_id)
            ->with('status', $item->parent
                ? "“{$item->name}” voltou para a pasta {$item->parent->name}."
                : "“{$item->name}” voltou para Meus materiais.");
    }

    public function download(StudyItem $item): StreamedResponse
    {
        Gate::authorize('view', $item);

        abort_unless($item->isDocument(), 404);

        return MaterialFiles::download($item->file_path, $item->downloadName());
    }

    /**
     * A lista em que o item está: a pasta dele ou a área da disciplina.
     */
    private function backToList(StudyItem $item): RedirectResponse
    {
        return redirect()->to($item->parent_id
            ? route('study.items.show', $item->parent_id)
            : StudyArea::url($item->owner, $item->subject));
    }
}
