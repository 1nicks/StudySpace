<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Material;
use App\Models\Subject;
use App\Models\User;
use App\Support\MaterialFiles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SubjectMaterialsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake(MaterialFiles::DISK);
    }

    private function actingAsStudentOf(Course $course): static
    {
        return $this->actingAs(User::factory()->for($course)->create());
    }

    public function test_estudante_ve_os_materiais_ativos_na_ordem_definida(): void
    {
        $subject = Subject::factory()->create(['name' => 'Cálculo I', 'term' => 5]);
        Material::factory()->for($subject)->create(['title' => 'Segundo', 'position' => 2, 'url' => 'https://www.example.com/aula']);
        Material::factory()->for($subject)->text('Leia o capítulo 1.')->create(['title' => 'Primeiro', 'position' => 1]);
        Material::factory()->for($subject)->inactive()->create(['title' => 'Rascunho', 'position' => 3]);
        Material::factory()->create(['title' => 'De outra disciplina']);

        $this->actingAsStudentOf($subject->course)->get(route('subjects.show', $subject))
            ->assertOk()
            ->assertSee('Cálculo I')
            ->assertSee('5º período')
            ->assertSeeInOrder(['Primeiro', 'Leia o capítulo 1.', 'Segundo', 'example.com', 'Abrir link'])
            ->assertSee('rel="noopener noreferrer"', false)
            ->assertDontSee('Rascunho')
            ->assertDontSee('De outra disciplina')
            ->assertDontSee('Editar');
    }

    public function test_grade_leva_a_pagina_da_disciplina_e_conta_os_materiais_ativos(): void
    {
        $subject = Subject::factory()->create();
        Material::factory()->for($subject)->count(2)->create();
        Material::factory()->for($subject)->inactive()->create();

        $this->actingAsStudentOf($subject->course)->get(route('dashboard'))
            ->assertSee(route('subjects.show', $subject))->assertSee('2 materiais');
    }

    public function test_disciplina_sem_material_explica_o_que_falta(): void
    {
        $subject = Subject::factory()->create(['term' => null]);

        $this->actingAsStudentOf($subject->course)->get(route('subjects.show', $subject))->assertOk()->assertSee('Nenhum material ainda');
    }

    public function test_estudante_nao_ve_disciplina_de_outro_curso_nem_inativa(): void
    {
        $subject = Subject::factory()->create();
        $inactive = Subject::factory()->for($subject->course)->inactive()->create();

        $this->actingAsStudentOf(Course::factory()->create())->get(route('subjects.show', $subject))->assertForbidden();
        $this->actingAsStudentOf($subject->course)->get(route('subjects.show', $inactive))->assertForbidden();
        $this->get(route('subjects.show', 999999))->assertNotFound();
    }

    public function test_estudante_do_curso_baixa_o_arquivo(): void
    {
        $material = Material::factory()->file('Apostila de Cálculo.pdf', 'conteúdo do arquivo')->create();

        $response = $this->actingAsStudentOf($material->subject->course)->get(route('materials.download', $material))
            ->assertOk()
            ->assertDownload()
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        // O nome com acento vai codificado, como o padrão HTTP pede.
        $this->assertStringContainsString("filename*=utf-8''".rawurlencode('Apostila de Cálculo.pdf'), $response->headers->get('Content-Disposition'));
        $this->assertSame('conteúdo do arquivo', $response->streamedContent());
    }

    public function test_arquivo_so_sai_para_quem_pode_ver_o_material(): void
    {
        $material = Material::factory()->file()->create();
        $inactive = Material::factory()->for($material->subject)->file()->inactive()->create();
        $hidden = Material::factory()->for(Subject::factory()->for($material->subject->course)->inactive())->file()->create();

        $this->get(route('materials.download', $material))->assertRedirect(route('login'));

        $this->actingAsStudentOf(Course::factory()->create())->get(route('materials.download', $material))->assertForbidden();

        $this->actingAsStudentOf($material->subject->course);
        $this->get(route('materials.download', $inactive))->assertForbidden();
        $this->get(route('materials.download', $hidden))->assertForbidden();

        $this->actingAs(User::factory()->administrator()->create());
        $this->get(route('materials.download', $inactive))->assertOk();
    }

    public function test_download_inexistente_responde_pagina_nao_encontrada(): void
    {
        $link = Material::factory()->create();
        $lost = Material::factory()->for($link->subject)->file()->create();
        Storage::disk(MaterialFiles::DISK)->delete($lost->file_path);
        $this->actingAsStudentOf($link->subject->course);

        $this->get(route('materials.download', $link))->assertNotFound();
        $this->get(route('materials.download', $lost))->assertNotFound();
    }

    public function test_conteudo_do_material_e_escapado(): void
    {
        $subject = Subject::factory()->create();
        Material::factory()->for($subject)->text('<script>alert(1)</script>')->create([
            'title' => '<b>título</b>', 'description' => '<img src=x onerror=alert(1)>',
        ]);

        $this->actingAsStudentOf($subject->course)->get(route('subjects.show', $subject))
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<b>título</b>', false)
            ->assertDontSee('<img src=x', false)
            ->assertSee('<script>alert(1)</script>');
    }

    public function test_texto_longo_abre_a_pedido(): void
    {
        $subject = Subject::factory()->create();
        Material::factory()->for($subject)->text(str_repeat('palavra ', 200))->create();

        $this->actingAsStudentOf($subject->course)->get(route('subjects.show', $subject))->assertSee('Ler o texto');
    }

    public function test_envio_acima_do_limite_do_php_mostra_a_pagina_em_portugues(): void
    {
        $limit = ini_parse_quantity(ini_get('post_max_size'));

        $this->call('POST', '/admin/disciplinas/1/materiais', server: ['CONTENT_LENGTH' => $limit + 1])
            ->assertStatus(413)->assertSee('Arquivo grande demais');
    }
}
