<?php

namespace App\Policies;

use App\Enums\ShareStatus;
use App\Models\StudyItemShare;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class StudyItemSharePolicy
{
    /**
     * Aceitar ou recusar: só a pessoa convidada, com o e-mail confirmado, e só
     * enquanto o convite espera resposta.
     */
    public function respond(User $user, StudyItemShare $share): Response
    {
        return $this->received($user, $share, ShareStatus::Pending);
    }

    public function leave(User $user, StudyItemShare $share): Response
    {
        return $this->received($user, $share, ShareStatus::Accepted);
    }

    private function received(User $user, StudyItemShare $share, ShareStatus $status): Response
    {
        $allowed = $share->user_id === $user->id
            && $user->hasVerifiedEmail()
            && $share->status === $status
            && $share->item?->isAvailable()
            && $share->item->owner->is_active;

        return $allowed ? Response::allow() : Response::denyAsNotFound();
    }
}
