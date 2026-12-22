<?php

namespace App\Policies;

use App\Models\StudyItem;
use App\Models\Subject;
use App\Models\User;
use App\Services\StudySharingService;
use Illuminate\Auth\Access\Response;

/**
 * Itens pessoais. Administrador não tem acesso especial, e quem não tem acesso
 * recebe a mesma resposta de um item que não existe.
 */
class StudyItemPolicy
{
    public function __construct(private readonly StudySharingService $sharing) {}

    /**
     * Quem abre a página da disciplina guarda itens nela: o estudante, nas
     * disciplinas ativas do próprio curso.
     */
    public function create(User $user, Subject $subject): bool
    {
        return $user->can('view', $subject);
    }

    /**
     * Quem mudou de curso, ou teve a disciplina inativada, ainda chega ao que guardou.
     */
    public function viewArea(User $user, Subject $subject): Response
    {
        return $this->allowOrHide(
            $this->create($user, $subject)
            || StudyItem::withTrashed()->whereBelongsTo($user, 'owner')->whereBelongsTo($subject)->exists()
        );
    }

    public function view(User $user, StudyItem $item): Response
    {
        return $this->allowOrHide(
            ($this->owns($user, $item) && $item->isAvailable()) || $this->sharing->hasAccess($user, $item)
        );
    }

    /**
     * Editar, mover, remover e escolher quem vê: somente o dono.
     */
    public function manage(User $user, StudyItem $item): Response
    {
        return $this->allowOrHide($this->owns($user, $item) && $item->isAvailable());
    }

    public function restore(User $user, StudyItem $item): Response
    {
        return $this->allowOrHide($this->owns($user, $item) && $item->trashed());
    }

    private function owns(User $user, StudyItem $item): bool
    {
        return $item->user_id === $user->id;
    }

    private function allowOrHide(bool $allowed): Response
    {
        return $allowed ? Response::allow() : Response::denyAsNotFound();
    }
}
