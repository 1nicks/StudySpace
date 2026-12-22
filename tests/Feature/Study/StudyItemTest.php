<?php

namespace Tests\Feature\Study;

use App\Enums\StudyItemType;
use App\Models\Course;
use App\Models\StudyItem;
use App\Models\Subject;
use App\Models\User;
use App\Services\StudyItemService;
use App\Support\MaterialFiles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudyItemTest extends TestCase
{
    use RefreshDatabase;

    private Subject $subject;

    private User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake(MaterialFiles::DISK);

        $this->subject = Subject::factory()->create(['name' => 'Cálculo I']);
        $this->owner = User::factory()->for($this->subject->course)->create();
        $this->actingAs($this->owner);
    }

    private function item(array $attributes = []): StudyItem
    {
        return StudyItem::factory()->for($this->owner, 'owner')->for($this->subject)->create($attributes);
    }

    private function folder(string $name, ?StudyItem $parent = null): StudyItem
    {
        return StudyItem::factory()->folder()->for($this->owner, 'owner')->for($this->subject)
            ->create(['name' => $name, 'parent_id' => $parent?->id]);
    }

    public function test_pagina_da_disciplina_convida_a_guardar_o_primeiro_item(): void
    {
        $this->get(route('subjects.show', $this->subject))->assertOk()
            ->assertSeeInOrder(['Materiais', 'Meus materiais', 'Guarde aqui o que é seu', 'Enviar documento', 'Escrever nota', 'Criar pasta']);
    }

    public function test_estudante_cria_pasta_e_nota_dentro_dela(): void
    {
        $this->get(route('study.create', [$this->subject, 'tipo' => 'pasta']))->assertOk()->assertSee('Criar pasta');
        $this->post(route('study.store', $this->subject), ['type' => 'folder', 'name' => 'Provas'])
            ->assertSessionHasNoErrors()->assertRedirect(route('subjects.show', $this->subject).'#meus-materiais');

        $folder = StudyItem::sole();
        $this->assertSame([$this->owner->id, $this->subject->id, null, StudyItemType::Folder], [$folder->user_id, $folder->subject_id, $folder->parent_id, $folder->type]);

        $this->get(route('study.create', [$this->subject, 'tipo' => 'nota', 'pasta' => $folder->id]))->assertOk()
            ->assertSee('<option value="'.$folder->id.'" selected>Provas</option>', false);
        $this->post(route('study.store', $this->subject), ['type' => 'note', 'name' => 'Limites', 'content' => "Linha 1\r\n  Linha 2", 'parent_id' => $folder->id])
            ->assertSessionHasNoErrors()->assertRedirect(route('study.items.show', $folder));

        $note = $folder->children()->sole();
        $this->assertSame("Linha 1\n  Linha 2", $note->content);
        $this->get(route('study.items.show', $folder))->assertOk()->assertSeeInOrder(['Cálculo I', 'Provas', 'Limites', 'Só você vê']);
        $this->get(route('study.items.show', $note))->assertOk()->assertSee("Linha 1\n  Linha 2", false);
        $this->get(route('subjects.show', $this->subject))->assertSee('Pasta com 1 item')->assertDontSee('Limites');
    }

    public function test_documento_fica_no_disco_privado_e_usa_o_nome_do_arquivo(): void
    {
        $this->get(route('study.create', [$this->subject, 'tipo' => 'documento']))->assertOk()
            ->assertSee('com até '.MaterialFiles::formatSize(MaterialFiles::maxBytes()));
        $this->post(route('study.store', $this->subject), [
            'type' => 'document', 'name' => '', 'file' => UploadedFile::fake()->create('Lista 1.pdf', 12, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $document = StudyItem::sole();
        $this->assertSame(['Lista 1', 'Lista 1.pdf', 12 * 1024], [$document->name, $document->file_name, $document->file_size]);
        $this->assertStringStartsWith('study-items/', $document->file_path);
        $this->assertStringNotContainsString('Lista', $document->file_path);
        Storage::disk(MaterialFiles::DISK)->assertExists($document->file_path);

        $this->get(route('subjects.show', $this->subject))->assertSee('PDF, 12 KB');
    }

    public function test_download_usa_o_nome_atual_do_item(): void
    {
        $document = StudyItem::factory()->document('resumo.pdf', 'texto do arquivo')->for($this->owner, 'owner')->for($this->subject)
            ->create(['name' => "Resumo\n1/2"]);

        $response = $this->get(route('study.items.download', $document))->assertOk()
            ->assertDownload('Resumo-1-2.pdf')->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->assertSame('texto do arquivo', $response->streamedContent());
        $this->get(route('study.items.show', $document))->assertOk()->assertSee('Resumo-1-2.pdf');
    }

    public function test_pasta_e_nota_nao_tem_download(): void
    {
        $this->get(route('study.items.download', $this->folder('Provas')))->assertNotFound();
        $this->get(route('study.items.download', $this->item()))->assertNotFound();
    }

    public function test_campos_sao_validados_conforme_o_tipo(): void
    {
        $store = route('study.store', $this->subject);

        $this->post($store, [])->assertSessionHasErrors(['type', 'name']);
        $this->post($store, ['type' => 'video', 'name' => 'X'])->assertSessionHasErrors('type');
        $this->post($store, ['type' => ['note'], 'name' => 'X'])->assertSessionHasErrors('type');
        $this->post($store, ['type' => 'folder', 'name' => str_repeat('a', 151)])->assertSessionHasErrors('name');
        $this->post($store, ['type' => 'note', 'name' => 'X'])->assertSessionHasErrors('content');
        $this->post($store, ['type' => 'note', 'name' => 'X', 'content' => str_repeat('a', 20001)])->assertSessionHasErrors('content');
        $this->post($store, ['type' => 'document', 'name' => 'X'])->assertSessionHasErrors(['file' => 'Escolha um arquivo.']);
        $this->post($store, ['type' => 'document', 'file' => UploadedFile::fake()->create('pagina.html', 1, 'text/html')])->assertSessionHasErrors('file');
        $this->post($store, ['type' => 'document', 'file' => UploadedFile::fake()->create('grande.pdf', MaterialFiles::maxKilobytes() + 1, 'application/pdf')])
            ->assertSessionHasErrors('file');

        $this->assertDatabaseEmpty('study_items');
        $this->assertSame([], Storage::disk(MaterialFiles::DISK)->allFiles());
        $this->get(route('study.create', [$this->subject, 'tipo' => 'video']))->assertNotFound();
    }

    public function test_documento_que_passa_do_espaco_da_conta_e_recusado(): void
    {
        config(['studyspace.study_storage_quota_mb' => 1]);
        $document = fn (int $bytes, ?User $owner = null) => StudyItem::factory()->document()
            ->for($owner ?? $this->owner, 'owner')->for($this->subject)->create(['file_size' => $bytes]);
        $upload = fn (int $kilobytes) => $this->post(route('study.store', $this->subject), [
            'type' => 'document', 'file' => UploadedFile::fake()->create('Lista.pdf', $kilobytes, 'application/pdf'),
        ]);

        // Os removidos contam, os de outra pessoa não. Sobram 24 KB.
        $document(500 * 1024);
        $document(500 * 1024)->delete();
        $document(900 * 1024, User::factory()->for($this->subject->course)->create());
        $files = Storage::disk(MaterialFiles::DISK)->allFiles();

        $upload(25)->assertSessionHasErrors(['file' => 'O arquivo não cabe no seu espaço de 1 MB. Você já usa 1000 KB, contando os documentos removidos.']);
        $this->assertDatabaseMissing('study_items', ['name' => 'Lista']);
        $this->assertSame($files, Storage::disk(MaterialFiles::DISK)->allFiles());

        $upload(24)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('study_items', ['name' => 'Lista', 'user_id' => $this->owner->id]);
        $upload(1)->assertSessionHasErrors('file');
    }

    public function test_espaco_cheio_nao_impede_pastas_notas_nem_o_uso_do_que_ja_existe(): void
    {
        config(['studyspace.study_storage_quota_mb' => 1]);
        $document = StudyItem::factory()->document()->for($this->owner, 'owner')->for($this->subject)->create(['file_size' => 2 * 1024 * 1024]);

        $this->post(route('study.store', $this->subject), ['type' => 'folder', 'name' => 'Provas'])->assertSessionHasNoErrors();
        $this->post(route('study.store', $this->subject), ['type' => 'note', 'name' => 'Nota', 'content' => 'x'])->assertSessionHasNoErrors();
        $this->put(route('study.items.update', $document), ['name' => 'Outro nome'])->assertSessionHasNoErrors();
        $this->get(route('study.items.download', $document))->assertOk();
        $this->patch(route('study.items.remove', $document))->assertRedirect();
        $this->patch(route('study.items.restore', $document))->assertRedirect();

        $this->assertFalse($document->refresh()->trashed());
    }

    public function test_formulario_de_documento_mostra_o_espaco_usado(): void
    {
        $form = route('study.create', [$this->subject, 'tipo' => 'documento']);
        config(['studyspace.study_storage_quota_mb' => 300]);

        $this->get($form)->assertOk()->assertSee('Você tem 300 MB para guardar documentos');

        StudyItem::factory()->document()->for($this->owner, 'owner')->for($this->subject)->create(['file_size' => 3 * 1024 * 1024]);
        $this->get($form)->assertOk()->assertSee('Você usa 3 MB dos 300 MB do seu espaço');
    }

    public function test_pasta_de_destino_precisa_ser_do_proprio_dono_e_da_mesma_disciplina(): void
    {
        $removed = $this->folder('Removida');
        $insideRemoved = $this->folder('Dentro da removida', $removed);
        $removed->delete();
        $other = Subject::factory()->for($this->subject->course)->create();

        $invalid = [
            'de outra pessoa' => StudyItem::factory()->folder()->for($this->subject)->create()->id,
            'de outra disciplina' => StudyItem::factory()->folder()->for($this->owner, 'owner')->for($other)->create()->id,
            'nota' => $this->item()->id,
            'removida' => $removed->id,
            'dentro de removida' => $insideRemoved->id,
            'inexistente' => 999999,
        ];

        foreach ($invalid as $case => $id) {
            $this->post(route('study.store', $this->subject), ['type' => 'folder', 'name' => "Nova {$case}", 'parent_id' => $id])
                ->assertSessionHasErrors(['parent_id' => 'Escolha uma pasta da lista.']);
            $this->assertDatabaseMissing('study_items', ['name' => "Nova {$case}"]);
        }
    }

    public function test_dono_renomeia_move_e_edita_a_nota(): void
    {
        $folder = $this->folder('Provas');
        $note = $this->item(['name' => 'Rascunho']);

        $this->get(route('study.items.edit', $note))->assertOk()->assertSee('Rascunho')->assertSee('Provas');
        $this->put(route('study.items.update', $note), ['name' => 'Final', 'content' => 'Novo texto', 'parent_id' => $folder->id])
            ->assertSessionHasNoErrors()->assertRedirect(route('study.items.show', $note));

        $note->refresh();
        $this->assertSame(['Final', 'Novo texto', $folder->id], [$note->name, $note->content, $note->parent_id]);

        $this->put(route('study.items.update', $note), ['name' => 'Final', 'content' => 'Novo texto', 'parent_id' => ''])->assertSessionHasNoErrors();
        $this->assertNull($note->refresh()->parent_id);
    }

    public function test_edicao_nao_troca_tipo_dono_disciplina_nem_arquivo(): void
    {
        $document = StudyItem::factory()->document()->for($this->owner, 'owner')->for($this->subject)->create();
        $before = $document->fresh();

        $this->put(route('study.items.update', $document), [
            'name' => 'Outro nome', 'type' => 'note', 'content' => 'x', 'user_id' => User::factory()->create()->id,
            'subject_id' => Subject::factory()->create()->id, 'file_path' => '.env',
        ])->assertSessionHasNoErrors();

        $columns = ['type', 'content', 'user_id', 'subject_id', 'file_path', 'file_name'];
        $this->assertSame('Outro nome', $document->refresh()->name);
        $this->assertSame($before->only($columns), $document->only($columns));
    }

    public function test_pasta_nao_entra_nela_mesma_nem_no_que_esta_dentro_dela(): void
    {
        $outer = $this->folder('Fora');
        $inner = $this->folder('Dentro', $outer);

        foreach ([$outer, $inner] as $destination) {
            $this->put(route('study.items.update', $outer), ['name' => 'Fora', 'parent_id' => $destination->id])->assertSessionHasErrors('parent_id');
        }

        $this->assertNull($outer->refresh()->parent_id);
    }

    public function test_pastas_param_no_limite_de_niveis(): void
    {
        $folders = [];

        for ($level = 1; $level <= StudyItemService::MAX_DEPTH; $level++) {
            $folders[$level] = $this->folder("Nível {$level}", $folders[$level - 1] ?? null);
        }

        $deepest = end($folders);
        $this->post(route('study.store', $this->subject), ['type' => 'folder', 'name' => 'Demais', 'parent_id' => $deepest->id])->assertSessionHasErrors('parent_id');
        $this->post(route('study.store', $this->subject), ['type' => 'note', 'name' => 'Cabe', 'content' => 'x', 'parent_id' => $deepest->id])->assertSessionHasNoErrors();
        $this->get(route('study.items.show', $deepest))->assertOk()->assertSee('Escrever nota')->assertDontSee('Criar pasta');

        // Uma pasta com outra dentro ocupa dois níveis, mesmo com a de dentro removida.
        $moving = $this->folder('Com outra dentro');
        $this->folder('Interna', $moving)->delete();
        $this->put(route('study.items.update', $moving), ['name' => 'X', 'parent_id' => $folders[4]->id])->assertSessionHasErrors('parent_id');
        $this->put(route('study.items.update', $moving), ['name' => 'X', 'parent_id' => $folders[3]->id])->assertSessionHasNoErrors();
    }

    public function test_remover_nao_apaga_e_restaurar_devolve_ao_lugar(): void
    {
        $folder = $this->folder('Provas');
        $document = StudyItem::factory()->document()->in($folder)->create(['name' => 'Prova 1']);

        $this->patch(route('study.items.remove', $document))->assertRedirect(route('study.items.show', $folder));

        $this->assertSoftDeleted($document);
        Storage::disk(MaterialFiles::DISK)->assertExists($document->file_path);
        $this->get(route('study.items.show', $document))->assertNotFound();
        $this->get(route('study.items.download', $document))->assertNotFound();
        $this->get(route('study.items.show', $folder))->assertOk()->assertSee('Esta pasta está vazia');
        $this->get(route('subjects.show', $this->subject))->assertSee('Ver removidos (1)');
        $this->get(route('study.removed', $this->subject))->assertOk()->assertSee('Prova 1');

        $this->patch(route('study.items.restore', $document))->assertRedirect(route('study.removed', $this->subject));
        $this->get(route('study.items.show', $folder))->assertSee('Prova 1');
        $this->get(route('study.items.download', $document))->assertOk();
    }

    public function test_pasta_removida_esconde_o_que_esta_nela_ate_ser_restaurada(): void
    {
        $folder = $this->folder('Provas');
        $inside = StudyItem::factory()->document()->in($this->folder('2026', $folder))->create();

        $this->patch(route('study.items.remove', $folder))->assertRedirect();

        foreach (['study.items.show', 'study.items.download', 'study.items.edit', 'study.access.index'] as $route) {
            $this->get(route($route, $inside))->assertNotFound();
        }
        $this->put(route('study.items.update', $inside), ['name' => 'X'])->assertNotFound();

        $this->patch(route('study.items.restore', $folder))->assertRedirect();
        $this->get(route('study.items.download', $inside))->assertOk();
    }

    public function test_item_restaurado_sai_da_pasta_que_continua_removida(): void
    {
        $folder = $this->folder('Provas');
        $note = StudyItem::factory()->in($folder)->create();
        $note->delete();
        $folder->delete();

        $this->patch(route('study.items.restore', $note))->assertRedirect();

        $this->assertNull($note->refresh()->parent_id);
        $this->get(route('study.items.show', $note))->assertOk();
    }

    public function test_so_item_removido_pode_ser_restaurado(): void
    {
        $this->patch(route('study.items.restore', $this->item()))->assertNotFound();
    }

    public function test_nao_existe_rota_que_apague_um_item(): void
    {
        $this->delete(route('study.items.show', $this->item()))->assertMethodNotAllowed();
    }

    public function test_nome_e_texto_sao_escapados(): void
    {
        $note = $this->item(['name' => '<b>nome</b>', 'content' => '<script>alert(1)</script>']);
        StudyItem::factory()->folder()->for($this->owner, 'owner')->for($this->subject)->create(['name' => '<img src=x onerror=alert(1)>']);

        foreach ([route('study.items.show', $note), route('study.items.edit', $note), route('subjects.show', $this->subject), route('study.access.index', $note)] as $url) {
            $this->get($url)->assertOk()
                ->assertDontSee('<script>alert(1)</script>', false)
                ->assertDontSee('<b>nome</b>', false)
                ->assertDontSee('<img src=x', false);
        }
    }

    public function test_quem_muda_de_curso_ainda_chega_ao_que_guardou(): void
    {
        $note = $this->item(['name' => 'Antiga']);
        $this->owner->course()->associate(Course::factory()->create())->save();

        $this->get(route('subjects.show', $this->subject))->assertForbidden();
        $this->get(route('dashboard'))->assertOk()->assertSee(route('study.index', $this->subject));
        $this->get(route('study.index', $this->subject))->assertOk()
            ->assertSee('Antiga')->assertSee('não está mais na sua grade')->assertDontSee('Escrever nota');
        $this->get(route('study.items.show', $note))->assertOk();
        $this->put(route('study.items.update', $note), ['name' => 'Renomeada', 'content' => 'x'])->assertSessionHasNoErrors();
        $this->post(route('study.store', $this->subject), ['type' => 'note', 'name' => 'Nova', 'content' => 'x'])->assertForbidden();
    }

    public function test_painel_nao_fala_de_outras_disciplinas_sem_necessidade(): void
    {
        $this->item();

        $this->get(route('dashboard'))->assertOk()->assertDontSee('fora da sua grade atual');
    }
}
