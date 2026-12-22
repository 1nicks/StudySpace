<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_recebe_o_link_em_portugues(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email])->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
            $mail = $notification->toMail($user);
            $html = (string) $mail->render();

            $this->assertSame('Redefinição de senha do StudySpace', $mail->subject);
            $this->assertStringContainsString('Este link vale por 60 minutos.', $html);
            $this->assertStringContainsString('Se o botão', $html);
            $this->get($mail->actionUrl)->assertOk()->assertSee($user->email);

            return true;
        });
    }

    public function test_resposta_e_igual_para_email_sem_conta(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email]);
        $known = session('status');

        $this->post(route('password.email'), ['email' => 'ninguem@example.com'])->assertSessionHasNoErrors();

        $this->assertSame($known, session('status'));
        Notification::assertSentTimes(ResetPassword::class, 1);
    }

    public function test_usuario_cria_nova_senha_com_link_valido(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'novasenha1',
            'password_confirmation' => 'novasenha1',
        ])->assertRedirect(route('login'))->assertSessionHas('status');

        $this->assertTrue(Hash::check('novasenha1', $user->fresh()->password));
    }

    public function test_link_invalido_e_recusado(): void
    {
        $user = User::factory()->create();

        $this->post(route('password.update'), [
            'token' => 'invalido',
            'email' => $user->email,
            'password' => 'novasenha1',
            'password_confirmation' => 'novasenha1',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_troca_de_senha_encerra_outra_sessao_aberta(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);
        $this->get(route('dashboard'))->assertOk();

        // Simula a troca feita em outro dispositivo.
        User::find($user->id)->update(['password' => 'novasenha1']);
        $this->app['auth']->forgetGuards();

        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }
}
