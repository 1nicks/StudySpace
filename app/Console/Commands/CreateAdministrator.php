<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class CreateAdministrator extends Command
{
    /**
     * @var string
     */
    protected $signature = 'studyspace:criar-admin';

    /**
     * @var string
     */
    protected $description = 'Cria uma conta de administrador do StudySpace';

    public function handle(UserService $users): int
    {
        $validator = Validator::make([
            'name' => $this->ask('Nome'),
            'email' => Str::lower((string) $this->ask('E-mail')),
            'password' => $this->secret('Senha (mínimo de 8 caracteres, com letras e números)'),
            'password_confirmation' => $this->secret('Repita a senha'),
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        $users->create([...$validator->validated(), 'role' => UserRole::Administrator->value]);

        $this->info('Administrador criado. Entre na plataforma com o e-mail e a senha informados.');

        return self::SUCCESS;
    }
}
