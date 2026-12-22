<?php

namespace Tests\Feature\Admin;

use App\Enums\MaterialType;
use App\Models\Material;
use App\Models\Subject;
use App\Models\User;
use App\Support\MaterialFiles;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MaterialManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake(MaterialFiles::DISK);
    }

    private function actingAsAdministrator(): static
    {
        return $this->actingAs(User::factory()->administrator()->create());
    }

    public function test_administrador_cadastra_um_link(): void
    {
        $subject = Subject::factory()->create();

        $this->actingAsAdministrator()->post(route('admin.subjects.materials.store', $subject), [
            'type' => 'link', 'title' => 'Videoaula', 'description' => 'Aula 1', 'url' => 'https://www.example.com/aula', 'content' => 'ignorado',
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.subjects.materials.index', $subject));

        $material = Material::sole();
        $this->assertTrue($material->subject->is($subject));
        $this->assertSame(MaterialType::Link, $material->type);
        $this->assertSame(['Videoaula', 'Aula 1', 'https://www.example.com/aula', null, true], [
            $material->title, $material->description, $material->url, $material->content, $material->is_active,
        ]);
        $this->assertSame('example.com', $material->summary());
    }

    public function test_administrador_cadastra_um_arquivo_no_disco_privado(): void
    {
        $subject = Subject::factory()->create();

        $this->actingAsAdministrator()->post(route('admin.subjects.materials.store', $subject), [
            'type' => 'file', 'title' => 'Apostila', 'file' => UploadedFile::fake()->create('Apostila de Cálculo.PDF', 300, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $material = Material::sole();
        $this->assertSame(['Apostila de Cálculo.pdf', 300 * 1024, 'PDF, 300 KB'], [$material->file_name, $material->file_size, $material->summary()]);
        $this->assertStringStartsWith('materials/', $material->file_path);
        $this->assertStringNotContainsString('Apostila', $material->file_path);
        Storage::disk(MaterialFiles::DISK)->assertExists($material->file_path);
    }

    public function test_administrador_cadastra_um_texto_e_mantem_as_linhas(): void
    {
        $subject = Subject::factory()->create();

        $this->actingAsAdministrator()->post(route('admin.subjects.materials.store', $subject), [
            'type' => 'text', 'title' => 'Resumo', 'content' => "Linha 1\r\n  Linha 2",
        ])->assertSessionHasNoErrors();

        $this->assertSame("Linha 1\n  Linha 2", Material::sole()->content);
    }

    public function test_material_valida_os_campos_do_tipo_escolhido(): void
    {
        $store = route('admin.subjects.materials.store', Subject::factory()->create());
        $this->actingAsAdministrator();

        $this->post($store, [])->assertSessionHasErrors(['type', 'title']);
        $this->post($store, ['type' => 'video', 'title' => 'X'])->assertSessionHasErrors('type');
        $this->post($store, ['type' => ['link'], 'title' => 'X'])->assertSessionHasErrors('type');
        $this->post($store, ['type' => 'link', 'title' => 'X'])->assertSessionHasErrors('url');
        $this->post($store, ['type' => 'file', 'title' => 'X'])->assertSessionHasErrors('file');
        $this->post($store, ['type' => 'text', 'title' => 'X'])->assertSessionHasErrors('content');
        $this->post($store, ['type' => 'text', 'title' => str_repeat('a', 151), 'description' => str_repeat('a', 501), 'content' => str_repeat('a', 20001)])
            ->assertSessionHasErrors(['title', 'description', 'content']);

        $this->assertDatabaseEmpty('materials');
    }

    #[DataProvider('unsafeLinks')]
    public function test_link_aceita_somente_http_e_https(string $url): void
    {
        $this->actingAsAdministrator()->post(route('admin.subjects.materials.store', Subject::factory()->create()), [
            'type' => 'link', 'title' => 'X', 'url' => $url,
        ])->assertSessionHasErrors(['url' => 'Informe o endereço completo, começando com http:// ou https://.']);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function unsafeLinks(): array
    {
        return [
            'javascript' => ['javascript:alert(1)'],
            'javascript com barras' => ['javascript://example.com/%0Aalert(1)'],
            'data' => ['data:text/html,<script>alert(1)</script>'],
            'ftp' => ['ftp://example.com/arquivo'],
            'sem protocolo' => ['example.com/aula'],
        ];
    }

    public function test_arquivo_respeita_formato_e_limite(): void
    {
        $store = route('admin.subjects.materials.store', Subject::factory()->create());
        $send = fn (UploadedFile $file) => $this->post($store, ['type' => 'file', 'title' => 'X', 'file' => $file]);
        $this->actingAsAdministrator();

        $send(UploadedFile::fake()->create('pagina.html', 10, 'text/html'))->assertSessionHasErrors('file');
        $send(UploadedFile::fake()->create('programa.exe', 10, 'application/x-msdownload'))->assertSessionHasErrors('file');
        $send(UploadedFile::fake()->create('disfarce.pdf', 10, 'application/x-msdownload'))->assertSessionHasErrors('file');
        $send(UploadedFile::fake()->create('grande.pdf', MaterialFiles::maxKilobytes() + 1, 'application/pdf'))->assertSessionHasErrors([
            'file' => 'O arquivo passa do limite de '.MaterialFiles::formatSize(MaterialFiles::maxBytes()).'.',
        ]);
        $this->assertDatabaseEmpty('materials');
        $this->assertSame([], Storage::disk(MaterialFiles::DISK)->allFiles());

        $send(UploadedFile::fake()->create('no-limite.pdf', MaterialFiles::maxKilobytes(), 'application/pdf'))->assertSessionHasNoErrors();
    }

    public function test_formulario_informa_o_limite_que_o_servidor_aceita(): void
    {
        $this->actingAsAdministrator()->get(route('admin.subjects.materials.create', Subject::factory()->create()))
            ->assertOk()->assertSee('com até '.MaterialFiles::formatSize(MaterialFiles::maxBytes()));

        $this->assertLessThanOrEqual(UploadedFile::getMaxFilesize(), MaterialFiles::maxBytes());
    }

    public function test_tamanho_do_arquivo_por_extenso(): void
    {
        $this->assertSame(['1 KB', '340 KB', '2 MB', '1,5 MB'], array_map(
            MaterialFiles::formatSize(...), [10, 340 * 1024, 2 * 1024 * 1024, 1536 * 1024],
        ));
    }

    public function test_edicao_mantem_o_tipo_e_o_arquivo_atual(): void
    {
        $material = Material::factory()->file('lista.pdf')->create();
        $path = $material->file_path;
        $this->actingAsAdministrator();

        $this->get(route('admin.subjects.materials.edit', $material))->assertOk()->assertSee('lista.pdf');
        $this->put(route('admin.subjects.materials.update', $material), ['type' => 'link', 'title' => 'Lista 1', 'url' => 'https://example.com'])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.subjects.materials.index', $material->subject));

        $material->refresh();
        $this->assertSame([MaterialType::File, 'Lista 1', $path, null], [$material->type, $material->title, $material->file_path, $material->url]);
    }

    public function test_trocar_o_arquivo_nao_apaga_o_anterior(): void
    {
        $material = Material::factory()->file('lista.pdf')->create();
        $previous = $material->file_path;

        $this->actingAsAdministrator()->put(route('admin.subjects.materials.update', $material), [
            'title' => $material->title, 'file' => UploadedFile::fake()->create('lista-2.docx', 20, 'application/zip'),
        ])->assertSessionHasNoErrors();

        $material->refresh();
        $this->assertSame('lista-2.docx', $material->file_name);
        $this->assertNotSame($previous, $material->file_path);
        Storage::disk(MaterialFiles::DISK)->assertExists([$previous, $material->file_path]);
    }

    public function test_administrador_edita_link_e_texto(): void
    {
        $link = Material::factory()->create();
        $text = Material::factory()->text()->create();
        $this->actingAsAdministrator();

        $this->put(route('admin.subjects.materials.update', $link), ['title' => 'Novo', 'url' => 'http://example.org/'])->assertSessionHasNoErrors();
        $this->put(route('admin.subjects.materials.update', $text), ['title' => 'Novo', 'content' => 'Corrigido'])->assertSessionHasNoErrors();
        $this->put(route('admin.subjects.materials.update', $link), ['title' => 'Novo', 'url' => 'javascript:alert(1)'])->assertSessionHasErrors('url');

        $this->assertSame('http://example.org/', $link->fresh()->url);
        $this->assertSame('Corrigido', $text->fresh()->content);
    }

    public function test_material_novo_entra_no_fim_e_pode_mudar_de_ordem(): void
    {
        $subject = Subject::factory()->create();
        $other = Material::factory()->create(['position' => 1]);
        $this->actingAsAdministrator();

        foreach (['A', 'B', 'C'] as $title) {
            $this->post(route('admin.subjects.materials.store', $subject), ['type' => 'text', 'title' => $title, 'content' => 'x']);
        }

        $order = fn () => $subject->materials()->pluck('title')->implode('');
        $move = fn (string $title, string $direction) => $this->patch(
            route('admin.subjects.materials.move', Material::where('title', $title)->sole()), ['direction' => $direction],
        )->assertSessionHasNoErrors()->assertRedirect(route('admin.subjects.materials.index', $subject));

        $this->assertSame('ABC', $order());
        $move('C', 'up');
        $this->assertSame('ACB', $order());
        $move('A', 'down');
        $this->assertSame('CAB', $order());
        $move('C', 'up');
        $move('B', 'down');
        $this->assertSame('CAB', $order());

        $this->patch(route('admin.subjects.materials.move', $other), ['direction' => 'lado'])->assertSessionHasErrors('direction');
        $this->assertSame(1, $other->fresh()->position);
    }

    public function test_administrador_inativa_e_reativa_sem_apagar(): void
    {
        $material = Material::factory()->create();
        $this->actingAsAdministrator();

        $this->patch(route('admin.subjects.materials.status', $material), ['is_active' => '0'])->assertSessionHas('status', 'Material inativado.');
        $this->assertFalse($material->fresh()->is_active);
        $this->get(route('admin.subjects.materials.index', $material->subject))->assertSee($material->title)->assertSee('Inativo');

        $this->patch(route('admin.subjects.materials.status', $material), ['is_active' => '1'])->assertSessionHas('status', 'Material ativado.');
        $this->assertTrue($material->fresh()->is_active);

        $this->delete("/admin/materiais/{$material->id}")->assertMethodNotAllowed();
        $this->assertModelExists($material);
    }

    public function test_listagem_mostra_so_os_materiais_da_disciplina(): void
    {
        $material = Material::factory()->create(['title' => 'Slides da aula']);
        Material::factory()->create(['title' => 'Outro material']);

        $this->actingAsAdministrator()->get(route('admin.subjects.materials.index', $material->subject))
            ->assertOk()->assertSee('Slides da aula')->assertDontSee('Outro material');
        $this->get(route('admin.subjects.index', ['curso' => $material->subject->course_id]))
            ->assertSee(route('admin.subjects.materials.index', $material->subject))->assertSee('Materiais (1)');
        $this->get(route('admin.subjects.materials.index', Subject::factory()->create()))->assertSee('Nenhum material cadastrado');
    }

    public function test_banco_impede_apagar_disciplina_com_materiais(): void
    {
        $material = Material::factory()->create();

        $this->expectException(QueryException::class);

        $material->subject->delete();
    }

    public function test_estudante_nao_acessa_a_gestao_de_materiais(): void
    {
        $material = Material::factory()->create(['title' => 'Original']);
        $subject = $material->subject;
        $this->actingAs(User::factory()->for($subject->course)->create());

        $this->get(route('admin.subjects.materials.index', $subject))->assertForbidden();
        $this->get(route('admin.subjects.materials.create', $subject))->assertForbidden();
        $this->post(route('admin.subjects.materials.store', $subject), ['type' => 'text', 'title' => 'X', 'content' => 'X'])->assertForbidden();
        $this->get(route('admin.subjects.materials.edit', $material))->assertForbidden();
        $this->put(route('admin.subjects.materials.update', $material), ['title' => 'X', 'url' => 'https://example.com'])->assertForbidden();
        $this->patch(route('admin.subjects.materials.status', $material), ['is_active' => '0'])->assertForbidden();
        $this->patch(route('admin.subjects.materials.move', $material), ['direction' => 'up'])->assertForbidden();

        $this->assertSame(1, Material::count());
        $this->assertSame(['Original', true], [$material->fresh()->title, $material->fresh()->is_active]);
    }

    public function test_visitante_vai_para_a_entrada(): void
    {
        $material = Material::factory()->create();

        $this->get(route('admin.subjects.materials.index', $material->subject))->assertRedirect(route('login'));
        $this->post(route('admin.subjects.materials.store', $material->subject), [])->assertRedirect(route('login'));
    }
}
