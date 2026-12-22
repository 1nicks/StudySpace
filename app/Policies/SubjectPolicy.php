<?php

namespace App\Policies;

use App\Models\Subject;
use App\Models\User;

class SubjectPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdministrator();
    }

    /**
     * Página da disciplina, com os materiais: só para estudantes do curso.
     */
    public function view(User $user, Subject $subject): bool
    {
        return ! $user->isAdministrator()
            && $subject->is_active
            && $user->course_id === $subject->course_id;
    }

    public function create(User $user): bool
    {
        return $user->isAdministrator();
    }

    public function update(User $user, Subject $subject): bool
    {
        return $user->isAdministrator();
    }
}
