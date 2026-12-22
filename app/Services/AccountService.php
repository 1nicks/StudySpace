<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class AccountService
{
    /**
     * Disco privado: a foto só sai por uma rota autenticada, sem storage:link.
     */
    public const PHOTO_DISK = 'local';

    private const PHOTO_DIRECTORY = 'account-photos';

    public function update(User $user, string $name, ?UploadedFile $photo = null): void
    {
        $user->name = $name;

        if ($photo === null) {
            $user->save();

            return;
        }

        $previousPath = $user->photo_path;
        $user->photo_path = $this->storePhoto($photo);

        try {
            $user->save();
        } catch (Throwable $exception) {
            Storage::disk(self::PHOTO_DISK)->delete($user->photo_path);

            throw $exception;
        }

        $this->deletePhoto($previousPath);
    }

    public function removePhoto(User $user): void
    {
        $previousPath = $user->photo_path;

        $user->photo_path = null;
        $user->save();

        $this->deletePhoto($previousPath);
    }

    /**
     * O nome do arquivo é sorteado, e a extensão vem do conteúdo. Nada do nome original é usado.
     */
    private function storePhoto(UploadedFile $photo): string
    {
        $path = $photo->store(self::PHOTO_DIRECTORY, self::PHOTO_DISK);

        if ($path === false) {
            throw new RuntimeException('Não foi possível gravar a foto da conta.');
        }

        return $path;
    }

    private function deletePhoto(?string $path): void
    {
        if ($path !== null) {
            Storage::disk(self::PHOTO_DISK)->delete($path);
        }
    }
}
