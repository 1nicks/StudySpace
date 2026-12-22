<?php

namespace App\Providers;

use App\Models\StudyItem;
use App\Services\StudySharingService;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Password::defaults(fn () => Password::min(8)->letters()->numbers());

        View::composer('components.sidebar', function (ViewInstance $view) {
            $item = request()->route('item');

            $view->with([
                // Convites sem resposta, contados no menu porque não há aviso por e-mail.
                'pendingInvitations' => app(StudySharingService::class)->pendingCountFor(auth()->user()),
                'viewingShared' => $item instanceof StudyItem && $item->user_id !== auth()->id(),
            ]);
        });

        ResetPassword::toMailUsing(fn (object $notifiable, string $token): MailMessage => (new MailMessage)
            ->subject('Redefinição de senha do StudySpace')
            ->greeting('Olá!')
            ->line('Recebemos um pedido para redefinir a senha da sua conta.')
            ->action('Redefinir senha', route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ]))
            ->line('Este link vale por '.config('auth.passwords.users.expire').' minutos.')
            ->line('Se você não fez o pedido, ignore este e-mail. Sua senha continua a mesma.')
            ->salutation('Equipe StudySpace'));

        VerifyEmail::toMailUsing(fn (object $notifiable, string $url): MailMessage => (new MailMessage)
            ->subject('Confirme o seu e-mail no StudySpace')
            ->greeting('Olá!')
            ->line('Confirme que este e-mail é seu para receber o que outras pessoas compartilham com você no StudySpace.')
            ->action('Confirmar e-mail', $url)
            ->line('Este link vale por '.config('auth.verification.expire').' minutos e pede que você entre na sua conta.')
            ->line('Se você não criou uma conta no StudySpace, ignore este e-mail.')
            ->salutation('Equipe StudySpace'));
    }
}
