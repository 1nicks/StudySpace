<?php

namespace App\Http\Controllers;

use App\Services\AccountService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AccountPhotoController extends Controller
{
    /**
     * Entrega a foto de quem está conectado. O endereço muda a cada foto (User::photoUrl),
     * então o navegador pode guardar a imagem.
     */
    public function show(Request $request): StreamedResponse
    {
        $disk = Storage::disk(AccountService::PHOTO_DISK);
        $path = $request->user()->photo_path;

        abort_unless($path !== null && $disk->exists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'private, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function destroy(Request $request, AccountService $accounts): RedirectResponse
    {
        $accounts->removePhoto($request->user());

        return redirect()->route('account.edit')->with('status', 'Foto removida.');
    }
}
