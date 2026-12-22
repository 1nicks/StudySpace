<?php

namespace App\Services;

use App\Enums\ShareStatus;
use App\Models\StudyItem;
use App\Models\StudyItemShare;
use App\Models\User;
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
        if (! $item->isAvailable() || ! $item->owner->is_active) {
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
     * O convite fica ligado à conta que existe agora. Sem conta, ele não passa
     * para quem se cadastrar depois, porque o e-mail do cadastro não é verificado.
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

    public function changeStatus(StudyItemShare $share, ShareStatus $status): void
    {
        $share->status = $status;
        $share->responded_at = now();
        $share->save();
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
