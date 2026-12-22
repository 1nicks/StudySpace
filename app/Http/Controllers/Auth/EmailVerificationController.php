<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Confirmação de que o e-mail da conta é da pessoa. Sem ela, a conta funciona,
 * mas não recebe o que outras pessoas compartilham.
 */
class EmailVerificationController extends Controller
{
    public function send(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return $this->backToShared('O seu e-mail já está confirmado.');
        }

        $user->sendEmailVerificationNotification();

        return $this->backToShared("Enviamos um link de confirmação para {$user->email}. Ele vale por ".config('auth.verification.expire').' minutos.');
    }

    /**
     * A assinatura é conferida aqui, e não pelo middleware signed, para quem
     * abre um link vencido saber como pedir outro.
     */
    public function verify(Request $request, string $id, string $hash): RedirectResponse
    {
        $user = $request->user();

        $isValid = $request->hasValidSignature()
            && hash_equals((string) $user->getKey(), $id)
            && hash_equals(sha1($user->getEmailForVerification()), $hash);

        if (! $isValid) {
            return $this->backToShared('Este link não vale mais ou é de outra conta. Entre na conta certa ou peça um novo link.');
        }

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        return $this->backToShared('E-mail confirmado. Os convites para você aparecem aqui.');
    }

    private function backToShared(string $status): RedirectResponse
    {
        return redirect()->route('study.shared')->with('status', $status);
    }
}
