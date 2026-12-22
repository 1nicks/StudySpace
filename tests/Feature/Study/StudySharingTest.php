<?php

namespace Tests\Feature\Study;

use App\Enums\ShareStatus;
use App\Models\StudyItem;
use App\Models\StudyItemShare;
use App\Models\User;
use App\Support\MaterialFiles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudySharingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Pessoa de outro curso, para provar que o acesso vem só do convite.
     */
    private User $friend;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake(MaterialFiles::DISK);

        $this->friend = User::factory()->create(['name' => 'Carla Nunes', 'email' => 'carla@example.com']);
    }

    private function invite(StudyItem $item, string $email): void
    {
        $this->actingAs($item->owner)->post(route('study.access.store', $item), ['email' => $email])
            ->assertSessionHasNoErrors()->assertRedirect(route('study.access.index', $item));
    }

    public function test_convidado_so_ve_o_conteudo_depois_de_aceitar(): void
    {
        $note = StudyItem::factory()->create(['name' => 'Resumo', 'content' => 'Conteúdo reservado']);
        $this->invite($note, 'Carla@Example.com');
        $share = StudyItemShare::sole();
        $this->assertSame(['carla@example.com', $this->friend->id, ShareStatus::Pending], [$share->email, $share->user_id, $share->status]);

        $this->actingAs($this->friend);
        $this->get(route('study.shared'))->assertOk()
            ->assertSeeInOrder(['1 convite espera a sua resposta', 'Resumo', $note->subject->name, $note->owner->name, 'Aceitar', 'Recusar'])
            ->assertDontSee('Conteúdo reservado')
            ->assertDontSee(route('study.items.show', $note));
        $this->get(route('study.items.show', $note))->assertNotFound();

        $this->patch(route('study.invitations.accept', $share))->assertRedirect(route('study.shared'));

        $this->get(route('study.shared'))->assertSee(route('study.items.show', $note))->assertDontSee('espera a sua resposta');
        $this->get(route('study.items.show', $note))->assertOk()->assertSee('Conteúdo reservado')->assertSee($note->owner->name);
    }

    public function test_menu_conta_os_convites_sem_resposta(): void
    {
        $this->actingAs($this->friend)->get(route('dashboard'))->assertDontSee('sidebar-count', false);

        StudyItem::factory()->count(2)->sharedWith($this->friend, ShareStatus::Pending)->create();
        StudyItem::factory()->sharedWith($this->friend)->create();

        $this->get(route('dashboard'))->assertSeeInOrder(['Compartilhados', 'sidebar-count', '2', 'convites novos'], false);
    }

    public function test_convite_recusado_nao_da_acesso(): void
    {
        $note = StudyItem::factory()->sharedWith($this->friend, ShareStatus::Pending)->create(['name' => 'Resumo']);

        $this->actingAs($this->friend)->patch(route('study.invitations.decline', StudyItemShare::sole()))->assertRedirect();

        $this->get(route('study.shared'))->assertDontSee('Resumo');
        $this->get(route('study.items.show', $note))->assertNotFound();
        $this->patch(route('study.invitations.accept', StudyItemShare::sole()))->assertNotFound();
        $this->actingAs($note->owner)->get(route('study.access.index', $note))->assertSee('Recusou o convite');
    }

    public function test_quem_aceita_baixa_mas_nao_altera(): void
    {
        $document = StudyItem::factory()->document('lista.pdf', 'texto')->sharedWith($this->friend)->create(['name' => 'Lista']);
        $this->actingAs($this->friend);

        $this->get(route('study.items.download', $document))->assertOk()->assertDownload('Lista.pdf');
        $this->get(route('study.items.show', $document))->assertOk()->assertSee('Baixar')
            ->assertDontSee('Editar')->assertDontSee('Compartilhar')->assertDontSee('Remover');

        $this->get(route('study.items.edit', $document))->assertNotFound();
        $this->put(route('study.items.update', $document), ['name' => 'Meu'])->assertNotFound();
        $this->patch(route('study.items.remove', $document))->assertNotFound();
        $this->get(route('study.access.index', $document))->assertNotFound();
        $this->post(route('study.access.store', $document), ['email' => 'outra@example.com'])->assertNotFound();
        $this->patch(route('study.access.revoke', [$document, StudyItemShare::sole()]))->assertNotFound();

        $this->assertSame('Lista', $document->refresh()->name);
        $this->assertSame(1, StudyItemShare::count());
    }

    public function test_pasta_compartilhada_vale_para_o_que_esta_nela_e_para_o_que_entrar_depois(): void
    {
        $private = StudyItem::factory()->folder()->create(['name' => 'Particular']);
        $shared = StudyItem::factory()->folder()->in($private)->sharedWith($this->friend)->create(['name' => 'Provas']);
        $inner = StudyItem::factory()->folder()->in($shared)->create(['name' => 'Antigas']);
        $sibling = StudyItem::factory()->in($private)->create(['name' => 'Diário']);

        $this->actingAs($private->owner)->post(route('study.store', $private->subject), [
            'type' => 'note', 'name' => 'Gabarito', 'content' => 'Letra C', 'parent_id' => $inner->id,
        ])->assertSessionHasNoErrors();

        $note = $inner->children()->sole();
        $this->actingAs($this->friend);
        $this->get(route('study.items.show', $shared))->assertOk()->assertSee('Antigas');
        // O caminho começa na pasta compartilhada: o que está acima é particular.
        $this->get(route('study.items.show', $note))->assertOk()
            ->assertSeeInOrder(['Compartilhados comigo', 'Provas', 'Antigas', 'Letra C'])
            ->assertDontSee('Particular')->assertDontSee('Diário');

        $this->get(route('study.items.show', $private))->assertNotFound();
        $this->get(route('study.items.show', $sibling))->assertNotFound();
    }

    public function test_item_que_sai_da_pasta_compartilhada_deixa_de_aparecer(): void
    {
        $folder = StudyItem::factory()->folder()->sharedWith($this->friend)->create();
        $note = StudyItem::factory()->in($folder)->create();
        $this->actingAs($this->friend)->get(route('study.items.show', $note))->assertOk();

        $this->actingAs($note->owner)->put(route('study.items.update', $note), ['name' => 'X', 'content' => 'x', 'parent_id' => ''])->assertSessionHasNoErrors();

        $this->actingAs($this->friend)->get(route('study.items.show', $note))->assertNotFound();
    }

    public function test_dono_ve_quem_tem_acesso_inclusive_pela_pasta(): void
    {
        $folder = StudyItem::factory()->folder()->sharedWith($this->friend)->create(['name' => 'Provas']);
        $note = StudyItem::factory()->in($folder)->create();
        $this->actingAs($folder->owner);

        $this->get(route('study.items.show', $folder))->assertSee('Compartilhado com 1 pessoa')->assertSee('Compartilhado pela pasta')->assertDontSee('Só você vê');
        $this->get(route('study.items.show', $note))->assertSee('Compartilhado com 1 pessoa')->assertDontSee('Só você vê');
        $this->get(route('study.access.index', $folder))->assertSeeInOrder(['Carla Nunes', 'carla@example.com', 'Tem acesso', 'Retirar acesso']);
        $this->get(route('study.access.index', $note))->assertSeeInOrder(['Também veem por causa da pasta', 'Carla Nunes', 'Provas']);
    }

    public function test_dono_retira_o_acesso(): void
    {
        $note = StudyItem::factory()->sharedWith($this->friend)->create(['name' => 'Resumo']);

        $this->actingAs($note->owner)->patch(route('study.access.revoke', [$note, StudyItemShare::sole()]))->assertRedirect();

        $this->assertSame(ShareStatus::Revoked, StudyItemShare::sole()->status);
        $this->actingAs($this->friend)->get(route('study.items.show', $note))->assertNotFound();
        $this->get(route('study.shared'))->assertDontSee('Resumo');
    }

    public function test_dono_cancela_convite_sem_resposta(): void
    {
        $note = StudyItem::factory()->sharedWith($this->friend, ShareStatus::Pending)->create();
        $share = StudyItemShare::sole();

        $this->actingAs($note->owner)->patch(route('study.access.revoke', [$note, $share]))->assertRedirect();

        $this->actingAs($this->friend)->patch(route('study.invitations.accept', $share))->assertNotFound();
        $this->get(route('study.items.show', $note))->assertNotFound();
    }

    public function test_convidado_sai_e_so_volta_com_convite_novo(): void
    {
        $note = StudyItem::factory()->sharedWith($this->friend)->create();
        $share = StudyItemShare::sole();

        $this->actingAs($this->friend)->patch(route('study.shared.leave', $share))->assertRedirect(route('study.shared'));
        $this->get(route('study.items.show', $note))->assertNotFound();
        $this->patch(route('study.invitations.accept', $share))->assertNotFound();

        $this->invite($note, 'carla@example.com');
        $this->assertSame(1, StudyItemShare::count());
        $this->actingAs($this->friend)->patch(route('study.invitations.accept', $share))->assertRedirect();
        $this->get(route('study.items.show', $note))->assertOk();
    }

    public function test_convidar_de_novo_quem_ja_tem_acesso_nao_muda_nada(): void
    {
        $note = StudyItem::factory()->sharedWith($this->friend)->create();

        $this->invite($note, 'carla@example.com');

        $this->assertSame(ShareStatus::Accepted, StudyItemShare::sole()->status);
    }

    public function test_convite_nao_revela_se_o_email_tem_conta(): void
    {
        $note = StudyItem::factory()->create();
        $pages = [];

        foreach (['carla@example.com', 'ninguem@example.com'] as $email) {
            $this->invite($note, $email);
            $page = $this->get(route('study.access.index', $note))->assertOk()->assertDontSee('Carla Nunes')->getContent();
            StudyItemShare::query()->delete();
            // Só o e-mail digitado e os números de cada registro podem mudar.
            $pages[] = preg_replace(['/'.preg_quote($email, '/').'/', '/acesso\/\d+/', '/value="[^"]*"/'], '', $page);
        }

        $this->assertSame($pages[0], $pages[1]);
    }

    public function test_convite_sem_conta_nao_passa_para_quem_se_cadastra_depois(): void
    {
        $note = StudyItem::factory()->create(['name' => 'Resumo']);
        $this->invite($note, 'nova@example.com');
        $newcomer = User::factory()->create(['email' => 'nova@example.com']);

        $this->actingAs($newcomer)->get(route('study.shared'))->assertDontSee('Resumo');
        $this->patch(route('study.invitations.accept', StudyItemShare::sole()))->assertNotFound();

        $this->invite($note, 'nova@example.com');
        $this->assertSame($newcomer->id, StudyItemShare::sole()->user_id);
        $this->actingAs($newcomer)->get(route('study.shared'))->assertSee('Resumo');
    }

    public function test_convite_valida_o_email(): void
    {
        $note = StudyItem::factory()->create();
        $this->actingAs($note->owner);
        $store = route('study.access.store', $note);

        $this->post($store, [])->assertSessionHasErrors('email');
        $this->post($store, ['email' => 'nada'])->assertSessionHasErrors('email');
        $this->post($store, ['email' => ['a@example.com']])->assertSessionHasErrors('email');
        $this->post($store, ['email' => mb_strtoupper($note->owner->email)])->assertSessionHasErrors(['email' => 'Este é o seu e-mail. Convide outra pessoa.']);

        $this->assertDatabaseEmpty('study_item_shares');
    }

    public function test_convites_tem_limite_por_hora(): void
    {
        $note = StudyItem::factory()->create();

        for ($i = 1; $i <= 30; $i++) {
            $this->invite($note, "pessoa{$i}@example.com");
        }

        $this->post(route('study.access.store', $note), ['email' => 'mais@example.com'])->assertTooManyRequests();
    }

    public function test_item_removido_some_para_o_convidado_e_volta_ao_ser_restaurado(): void
    {
        $folder = StudyItem::factory()->folder()->create();
        $document = StudyItem::factory()->document()->in($folder)->sharedWith($this->friend)->create(['name' => 'Lista']);
        $folder->delete();

        $this->actingAs($this->friend);
        $this->get(route('study.items.show', $document))->assertNotFound();
        $this->get(route('study.items.download', $document))->assertNotFound();
        $this->get(route('study.shared'))->assertOk()->assertDontSee('Lista');

        $folder->restore();
        $this->get(route('study.items.download', $document))->assertOk();
    }

    public function test_conta_inativa_do_dono_suspende_o_acesso(): void
    {
        $note = StudyItem::factory()->sharedWith($this->friend)->create(['name' => 'Resumo']);
        $note->owner->forceFill(['is_active' => false])->save();

        $this->actingAs($this->friend)->get(route('study.items.show', $note))->assertNotFound();
        $this->get(route('study.shared'))->assertDontSee('Resumo');
    }

    public function test_menu_marca_compartilhados_ao_abrir_item_de_outra_pessoa(): void
    {
        $note = StudyItem::factory()->sharedWith($this->friend)->create();

        $html = $this->actingAs($this->friend)->get(route('study.items.show', $note))->assertOk()->getContent();

        preg_match_all('/href="([^"]+)"\s+aria-current="page"/', $html, $current);
        $this->assertSame([route('study.shared')], $current[1]);
    }

    public function test_convite_de_outro_curso_funciona_sem_abrir_a_disciplina(): void
    {
        $note = StudyItem::factory()->sharedWith($this->friend)->create();
        $this->assertNotSame($this->friend->course_id, $note->subject->course_id);

        $this->actingAs($this->friend)->get(route('study.items.show', $note))->assertOk();
        $this->get(route('subjects.show', $note->subject))->assertForbidden();
        $this->get(route('study.index', $note->subject))->assertNotFound();
    }
}
