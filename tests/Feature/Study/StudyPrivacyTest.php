<?php

namespace Tests\Feature\Study;

use App\Enums\ShareStatus;
use App\Models\StudyItem;
use App\Models\StudyItemShare;
use App\Models\User;
use App\Support\MaterialFiles;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Ninguém além do dono e de quem aceitou um convite chega a um item, por
 * nenhum endereço. Isso inclui o administrador.
 */
class StudyPrivacyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake(MaterialFiles::DISK);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function outsiders(): array
    {
        return [
            'colega do mesmo curso' => ['classmate'],
            'estudante de outro curso' => ['stranger'],
            'administrador' => ['administrator'],
            'convidado que ainda não respondeu' => ['pending'],
            'convidado que recusou' => ['declined'],
            'convidado que perdeu o acesso' => ['revoked'],
            'convidado que saiu' => ['left'],
        ];
    }

    private function outsider(string $case, StudyItem $item): User
    {
        $user = match ($case) {
            'classmate' => User::factory()->create(['course_id' => $item->subject->course_id]),
            'administrator' => User::factory()->administrator()->create(),
            default => User::factory()->create(),
        };

        if ($status = ShareStatus::tryFrom($case)) {
            (new StudyItemShare)->forceFill([
                'study_item_id' => $item->id, 'user_id' => $user->id, 'email' => $user->email, 'status' => $status, 'invited_at' => now(),
            ])->save();
        }

        return $user;
    }

    #[DataProvider('outsiders')]
    public function test_quem_nao_tem_acesso_recebe_pagina_nao_encontrada_em_todas_as_rotas(string $case): void
    {
        $document = StudyItem::factory()->document()->create(['name' => 'Segredo']);
        $removed = StudyItem::factory()->for($document->owner, 'owner')->for($document->subject)->create();
        $removed->delete();
        $share = (new StudyItemShare)->forceFill([
            'study_item_id' => $document->id, 'email' => 'terceiro@example.com', 'status' => ShareStatus::Pending, 'invited_at' => now(),
        ]);
        $share->save();

        $this->actingAs($this->outsider($case, $document));

        $requests = [
            ['GET', route('study.items.show', $document), []],
            ['GET', route('study.items.download', $document), []],
            ['GET', route('study.items.edit', $document), []],
            ['PUT', route('study.items.update', $document), ['name' => 'Invadido']],
            ['PUT', route('study.items.update', $document), []],
            ['PATCH', route('study.items.remove', $document), []],
            ['PATCH', route('study.items.restore', $removed), []],
            ['GET', route('study.access.index', $document), []],
            ['POST', route('study.access.store', $document), ['email' => 'x@example.com']],
            ['POST', route('study.access.store', $document), []],
            ['PATCH', route('study.access.revoke', [$document, $share]), []],
            ['PATCH', route('study.invitations.accept', $share), []],
            ['PATCH', route('study.invitations.decline', $share), []],
            ['PATCH', route('study.shared.leave', $share), []],
        ];

        foreach ($requests as [$method, $url, $data]) {
            $this->call($method, $url, $data)->assertNotFound()->assertDontSee('Segredo');
        }

        $this->assertSame('Segredo', $document->refresh()->name);
        $this->assertFalse($document->trashed());
        $this->assertSoftDeleted($removed);
        $this->assertSame(ShareStatus::Pending, $share->refresh()->status);
    }

    public function test_toda_rota_de_itens_exige_entrar(): void
    {
        $item = StudyItem::factory()->document()->sharedWith(User::factory()->create(), ShareStatus::Pending)->create();
        $parameters = ['item' => $item->id, 'share' => StudyItemShare::sole()->id, 'subject' => $item->subject_id];
        $checked = 0;

        foreach (Route::getRoutes() as $route) {
            if (! str_starts_with((string) $route->getName(), 'study.')) {
                continue;
            }

            $url = route($route->getName(), array_intersect_key($parameters, array_flip($route->parameterNames())));
            $this->call($route->methods()[0], $url)->assertRedirect(route('login'));
            $checked++;
        }

        $this->assertSame(17, $checked);
    }

    public function test_item_sem_acesso_responde_igual_a_item_que_nao_existe(): void
    {
        $item = StudyItem::factory()->create();
        $this->actingAs(User::factory()->create());

        $this->assertSame(
            $this->get(route('study.items.show', 999999))->assertNotFound()->getContent(),
            $this->get(route('study.items.show', $item))->assertNotFound()->getContent(),
        );
        $this->assertSame(
            $this->getJson(route('study.items.show', 999999))->assertNotFound()->getContent(),
            $this->getJson(route('study.items.show', $item))->assertNotFound()->getContent(),
        );
    }

    public function test_listas_mostram_somente_os_itens_de_quem_esta_conectado(): void
    {
        $item = StudyItem::factory()->create(['name' => 'Segredo']);
        $removed = StudyItem::factory()->for($item->owner, 'owner')->for($item->subject)->create(['name' => 'Segredo antigo']);
        $removed->delete();

        $this->actingAs(User::factory()->create(['course_id' => $item->subject->course_id]));

        foreach ([route('subjects.show', $item->subject), route('study.index', $item->subject), route('study.removed', $item->subject), route('dashboard'), route('study.shared')] as $url) {
            $this->get($url)->assertOk()->assertDontSee('Segredo')->assertDontSee('Ver removidos');
        }
    }

    public function test_nenhuma_tela_do_administrador_mostra_itens_pessoais(): void
    {
        $item = StudyItem::factory()->folder()->create(['name' => 'Segredo']);
        $document = StudyItem::factory()->document('segredo.pdf')->in($item)->create(['name' => 'Segredo 2']);
        $this->actingAs(User::factory()->administrator()->create());

        $pages = [
            route('dashboard'), route('study.shared'), route('admin.courses.index'), route('admin.subjects.index'), route('admin.users.index'),
            route('admin.subjects.edit', $item->subject), route('admin.subjects.materials.index', $item->subject), route('admin.users.edit', $item->owner),
        ];

        foreach ($pages as $url) {
            $this->get($url)->assertOk()->assertDontSee('Segredo')->assertDontSee('meus-materiais/', false);
        }

        $this->get(route('study.index', $item->subject))->assertNotFound();
        $this->get(route('study.removed', $item->subject))->assertNotFound();
        $this->get(route('study.create', [$item->subject, 'tipo' => 'nota']))->assertForbidden();
        $this->post(route('study.store', $item->subject), ['type' => 'folder', 'name' => 'X', 'parent_id' => $item->id])->assertForbidden();
        $this->get('/storage/'.$document->file_path)->assertForbidden();
    }

    public function test_administrador_convidado_ve_somente_o_que_aceitou(): void
    {
        $administrator = User::factory()->administrator()->create();
        $shared = StudyItem::factory()->sharedWith($administrator)->create();
        $private = StudyItem::factory()->for($shared->owner, 'owner')->for($shared->subject)->create();

        $this->actingAs($administrator)->get(route('study.items.show', $shared))->assertOk();
        $this->get(route('study.items.show', $private))->assertNotFound();
    }

    public function test_convite_de_um_item_nao_e_alterado_pelo_endereco_de_outro(): void
    {
        $mine = StudyItem::factory()->create();
        $other = StudyItem::factory()->sharedWith(User::factory()->create())->create();
        $share = $other->shares()->sole();

        $this->actingAs($mine->owner)->patch(route('study.access.revoke', [$mine, $share]))->assertNotFound();

        $this->assertSame(ShareStatus::Accepted, $share->refresh()->status);
    }

    public function test_banco_impede_apagar_dono_ou_pasta_com_itens(): void
    {
        $folder = StudyItem::factory()->folder()->create();
        StudyItem::factory()->in($folder)->create();

        $this->assertThrows(fn () => $folder->forceDelete(), QueryException::class);
        $this->assertThrows(fn () => $folder->owner->delete(), QueryException::class);
    }
}
