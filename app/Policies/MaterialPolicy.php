<?php

namespace App\Policies;

use App\Models\Material;
use App\Models\User;

class MaterialPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdministrator();
    }

    /**
     * O administrador abre qualquer material. O estudante, só os ativos das
     * disciplinas que ele pode ver.
     */
    public function view(User $user, Material $material): bool
    {
        return $user->isAdministrator()
            || ($material->is_active && $user->can('view', $material->subject));
    }

    public function create(User $user): bool
    {
        return $user->isAdministrator();
    }

    public function update(User $user, Material $material): bool
    {
        return $user->isAdministrator();
    }
}
