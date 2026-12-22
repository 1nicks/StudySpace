<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdministrator();
    }

    public function create(User $user): bool
    {
        return $user->isAdministrator();
    }

    public function update(User $user, User $target): bool
    {
        return $user->isAdministrator();
    }

    /**
     * Ninguém muda o próprio perfil. Assim a plataforma nunca fica sem administrador.
     */
    public function changeRole(User $user, User $target): bool
    {
        return $user->isAdministrator() && $user->isNot($target);
    }

    /**
     * Ninguém inativa a própria conta, pelo mesmo motivo.
     */
    public function changeStatus(User $user, User $target): bool
    {
        return $user->isAdministrator() && $user->isNot($target);
    }
}
