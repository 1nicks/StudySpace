<?php

namespace Tests\Feature\Auth;

use App\Models\Course;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use RuntimeException;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function link(User $user, ?string $email = null): string
    {
        return URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->id, 'hash' => sha1($email ?? $user->email),
        ]);
    }

    private function register(): User
    {
        $this->post(route('register.store'), [
            'name' => 'Ana Souza', 'email' => 'ana@example.com', 'course_id' => Course::factory()->create()->id,
            'password' => 'segredo123', 'password_confirmation' => 'segredo123',
        ])->assertRedirect(route('dashboard'));

        return User::sole();
    }

    public function test_cadastro_envia_o_link_em_portugues_e_o_link_confirma_a_conta(): void
    {
        Notification::fake();
        $user = $this->register();
        $this->assertFalse($user->hasVerifiedEmail());
        $url = null;

        Notification::assertSentToTimes($user, VerifyEmail::class, 1);
        Notification::assertSentTo($user, VerifyEmail::class, function (VerifyEmail $notification) use ($user, &$url) {
            $mail = $notification->toMail($user);
            $html = (string) $mail->render();
            $url = $mail->actionUrl;

            $this->assertSame('Confirme o seu e-mail no StudySpace', $mail->subject);
            $this->assertStringContainsString('Este link vale por 60 minutos', $html);

            return true;
        });

        $this->get($url)->assertRedirect(route('study.shared'))->assertSessionHas('status', 'E-mail confirmado. Os convites para você aparecem aqui.');
        $this->assertTrue($user->refresh()->hasVerifiedEmail());
    }

    public function test_falha_no_envio_nao_impede_o_cadastro_e_fica_registrada(): void
    {
        Exceptions::fake();
        Event::listen(Registered::class, fn () => throw new RuntimeException('Servidor de e-mail fora do ar.'));

        $this->assertAuthenticatedAs($this->register());

        Exceptions::assertReported(RuntimeException::class);
    }

    public function test_pessoa_pede_outro_link_e_quem_ja_confirmou_nao_recebe(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();
        $verified = User::factory()->create();

        $this->actingAs($user)->post(route('verification.send'))->assertRedirect(route('study.shared'))->assertSessionHas('status');
        $this->actingAs($verified)->post(route('verification.send'))->assertRedirect(route('study.shared'));

        Notification::assertSentTo($user, VerifyEmail::class);
        Notification::assertNotSentTo($verified, VerifyEmail::class);
    }

    public function test_pedidos_de_link_tem_limite_por_hora(): void
    {
        Notification::fake();
        $this->actingAs(User::factory()->unverified()->create());

        foreach (range(1, 5) as $attempt) {
            $this->post(route('verification.send'))->assertRedirect();
        }

        $this->post(route('verification.send'))->assertTooManyRequests();
        Notification::assertSentTimes(VerifyEmail::class, 5);
    }

    public function test_link_vencido_alterado_ou_de_outra_conta_nao_confirma(): void
    {
        $user = User::factory()->unverified()->create();
        $other = User::factory()->unverified()->create();
        $expired = $this->link($user);
        $this->actingAs($user);

        $invalid = [
            'alterado' => $this->link($user).'0',
            'sem assinatura' => route('verification.verify', ['id' => $user->id, 'hash' => sha1($user->email)]),
            'de outra conta' => $this->link($other),
            'do e-mail anterior' => $this->link($user, 'antigo@example.com'),
        ];

        foreach ($invalid as $case => $url) {
            $this->get($url)->assertRedirect(route('study.shared'));
            $this->assertStringContainsString('Este link não vale mais', session('status'), $case);
        }

        $this->travel(61)->minutes();
        $this->get($expired)->assertRedirect(route('study.shared'));

        $this->assertFalse($user->refresh()->hasVerifiedEmail());
        $this->assertFalse($other->refresh()->hasVerifiedEmail());
    }

    public function test_link_aberto_sem_entrar_pede_a_entrada_e_depois_confirma(): void
    {
        $user = User::factory()->unverified()->create();
        $url = $this->link($user);

        $this->get($url)->assertRedirect(route('login'));
        $this->assertFalse($user->refresh()->hasVerifiedEmail());

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])->assertRedirect($url);
        $this->get($url)->assertRedirect(route('study.shared'));

        $this->assertTrue($user->refresh()->hasVerifiedEmail());
    }
}
