<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Valores iniciais do modelo. Perfil, situação, curso e foto ficam fora de
     * Fillable para que só mudem de forma explícita no código.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'role' => UserRole::Student->value,
        'is_active' => true,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * @return HasMany<Enrollment, $this>
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function isAdministrator(): bool
    {
        return $this->role === UserRole::Administrator;
    }

    /**
     * Primeira letra do primeiro e do último nome, para quando não há foto.
     */
    public function initials(): string
    {
        $words = Str::of($this->name)->squish()->explode(' ');
        $words = $words->count() > 1 ? [$words->first(), $words->last()] : $words->all();

        return Str::upper(implode('', array_map(fn (string $word) => Str::substr($word, 0, 1), $words)));
    }

    /**
     * Endereço da própria foto. O código no fim muda junto com o arquivo, para o navegador não mostrar a anterior.
     */
    public function photoUrl(): ?string
    {
        return $this->photo_path === null
            ? null
            : route('account.photo', ['v' => substr(sha1($this->photo_path), 0, 12)]);
    }
}
