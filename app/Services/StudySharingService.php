<?php

namespace App\Services;

use App\Enums\ShareStatus;
use App\Models\StudyItem;
use App\Models\StudyItemShare;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Quem pode ver um item pessoal, além do dono, e o caminho até esse acesso.
 */
class StudySharingService
{
    /**
     * O convite aceito para uma pasta vale para tudo o que está nela, agora e depois.
     */
    public function hasAccess(User $user, StudyItem $item): bool
    {
        return $this->firstSharedItem($user, $item) !== null;
    }

    /**
     * Item mais externo do caminho que foi compartilhado com a pessoa. As pastas
     * acima dele são particulares e nunca aparecem para ela.
     */
    public function firstSharedItem(User $user, StudyItem $item): ?StudyItem
    {
        if (! $user->hasVerifiedEmail() || ! $item->isAvailable() || ! $item->owner->is_active) {
            return null;
        }

        $path = $item->ancestors()->push($item);
        $sharedIds = StudyItemShare::query()
            ->whereIn('study_item_id', $path->pluck('id'))
            ->where('user_id', $user->id)
            ->where('status', ShareStatus::Accepted)
            ->pluck('study_item_id');

        return $path->first(fn (StudyItem $step) => $sharedIds->contains($step->id));
    }

    /**
     * Convites aceitos que dão acesso ao item, feitos nele ou em uma pasta acima.
     *
     * @return Collection<int, StudyItemShare>
     */
    public function grantsFor(StudyItem $item): Collection
    {
        return StudyItemShare::query()
            ->whereIn('study_item_id', $item->ancestors()->push($item)->pluck('id'))
            ->where('status', ShareStatus::Accepted)
            ->with(['user', 'item'])
            ->orderBy('id')
            ->get();
    }

    /**
     * Registra o convite. O retorno é o mesmo com ou sem conta no e-mail, para
     * que o formulário não sirva para descobrir quem usa o StudySpace.
     *
     * O convite fica ligado à conta que existe agora, e só aparece para ela com o
     * e-mail confirmado. Sem conta, ele não passa para quem se cadastrar depois.
     */
    public function invite(StudyItem $item, string $email): StudyItemShare
    {
        return DB::transaction(function () use ($item, $email) {
            StudyItem::whereKey($item->id)->lockForUpdate()->first();

            $account = User::where('email', $email)->first();

            $share = ($account ? $item->shares()->where('user_id', $account->id)->first() : null)
                ?? $item->shares()->whereNull('user_id')->where('email', $email)->first()
                ?? new StudyItemShare;

            if ($share->status === ShareStatus::Accepted) {
                return $share;
            }

            $share->study_item_id = $item->id;
            $share->user_id = $account?->id;
            $share->email = $email;
            $share->status = ShareStatus::Pending;
            $share->invited_at = now();
            $share->responded_at = null;
            $share->save();

            return $share;
        });
    }

    /**
     * Muda a situação e devolve a anterior. A situação é relida com a linha
     * bloqueada: quem chega depois de uma mudança simultânea encontra o convite
     * como ele ficou, e um aceite não desfaz uma retirada.
     *
     * @throws ModelNotFoundException<StudyItemShare> quando a mudança não cabe mais. A resposta é 404, como na Policy.
     */
    public function changeStatus(StudyItemShare $share, ShareStatus $status): ShareStatus
    {
        return DB::transaction(function () use ($share, $status) {
            $current = StudyItemShare::whereKey($share->id)
                ->whereIn('status', $status->allowedFrom())
                ->lockForUpdate()
                ->firstOrFail();

            $previous = $current->status;
            $current->status = $status;
            $current->responded_at = now();
            $current->save();

            return $previous;
        });
    }

    /**
     * Quantos convites pendingFor devolveria, em uma só consulta. O menu usa este
     * número em todas as páginas.
     */
    public function pendingCountFor(User $user): int
    {
        if (! $user->hasVerifiedEmail()) {
            return 0;
        }

        $query = StudyItemShare::query()
            ->where('study_item_shares.user_id', $user->id)
            ->where('study_item_shares.status', ShareStatus::Pending)
            ->join('study_items as item', 'item.id', '=', 'study_item_shares.study_item_id')
            ->whereNull('item.deleted_at')
            ->join('users as owner', 'owner.id', '=', 'item.user_id')
            ->where('owner.is_active', true);

        // Uma pasta removida, em qualquer nível acima, também esconde o item.
        for ($level = 1, $below = 'item'; $level <= StudyItemService::MAX_DEPTH; $level++) {
            $folder = "folder_{$level}";
            $query->leftJoin("study_items as {$folder}", "{$folder}.id", '=', "{$below}.parent_id")
                ->whereNull("{$folder}.deleted_at");
            $below = $folder;
        }

        return $query->count();
    }

    /**
     * @return Collection<int, StudyItemShare>
     */
    public function pendingFor(User $user): Collection
    {
        return $this->receivedBy($user, ShareStatus::Pending);
    }

    /**
     * @return Collection<int, StudyItemShare>
     */
    public function acceptedFor(User $user): Collection
    {
        return $this->receivedBy($user, ShareStatus::Accepted);
    }

    /**
     * @return Collection<int, StudyItemShare>
     */
    private function receivedBy(User $user, ShareStatus $status): Collection
    {
        if (! $user->hasVerifiedEmail()) {
            return collect();
        }

        return StudyItemShare::query()
            ->where('user_id', $user->id)
            ->where('status', $status)
            ->with(['item.owner', 'item.subject'])
            ->latest('invited_at')
            ->latest('id')
            ->get()
            // Item removido, em pasta removida ou de conta inativa não aparece.
            ->filter(fn (StudyItemShare $share) => $share->item?->isAvailable() && $share->item->owner->is_active)
            ->values();
    }
}
