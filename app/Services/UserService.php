<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\User;

class UserService
{
    /**
     * Cadastro feito pelo próprio estudante. O perfil nunca vem da requisição.
     *
     * @param  array{name: string, email: string, password: string, course_id: int|string}  $data
     */
    public function registerStudent(array $data): User
    {
        return $this->create([...$data, 'role' => UserRole::Student->value]);
    }

    /**
     * @param  array{name: string, email: string, password: string, role: string, course_id?: int|string|null}  $data
     */
    public function create(array $data): User
    {
        $user = new User;
        $user->password = $data['password'];

        return $this->fillAndSave($user, $data);
    }

    /**
     * @param  array{name: string, email: string, role: string, course_id?: int|string|null}  $data
     */
    public function update(User $user, array $data): User
    {
        return $this->fillAndSave($user, $data);
    }

    public function changeStatus(User $user, bool $isActive): User
    {
        $user->is_active = $isActive;
        $user->save();

        return $user;
    }

    /**
     * Estudante sempre tem um curso. Administrador nunca tem.
     *
     * @param  array{name: string, email: string, role: string, course_id?: int|string|null}  $data
     */
    private function fillAndSave(User $user, array $data): User
    {
        $role = UserRole::from($data['role']);

        $user->name = $data['name'];
        $user->email = $data['email'];

        // A confirmação vale para o endereço, não para a conta.
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->role = $role;
        $user->course_id = $role === UserRole::Student ? ($data['course_id'] ?? null) : null;
        $user->save();

        return $user;
    }
}
