<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use App\Services\AccountService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Imagens reais de 2 x 2 pixels, para os testes não dependerem da extensão GD.
     */
    private const IMAGES = [
        'png' => 'iVBORw0KGgoAAAANSUhEUgAAAAIAAAACCAIAAAD91JpzAAAAFklEQVR4nGMUK//PwMDAxMDAwMDAAAAR0QGQShCHQgAAAABJRU5ErkJggg==',
        'jpg' => '/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDABsSFBcUERsXFhceHBsgKEIrKCUlKFE6PTBCYFVlZF9VXVtqeJmBanGQc1tdhbWGkJ6jq62rZ4C8ybqmx5moq6T/2wBDARweHigjKE4rK06kbl1upKSkpKSkpKSkpKSkpKSkpKSkpKSkpKSkpKSkpKSkpKSkpKSkpKSkpKSkpKSkpKSkpKT/wAARCAACAAIDASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwCCiiivYPOP/9k=',
        'webp' => 'UklGRjYAAABXRUJQVlA4ICoAAACQAQCdASoCAAIABABoJaACdLoAA5gA/txR//G8eBXkuyv/1te28MKAAAA=',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake(AccountService::PHOTO_DISK);
    }

    /**
     * Arquivo de verdade, para o tipo ser lido do conteúdo, como em produção.
     */
    private function upload(string $contents, string $name, int $error = UPLOAD_ERR_OK): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'foto');
        file_put_contents($path, $contents);
        $this->beforeApplicationDestroyed(fn () => @unlink($path));

        return new UploadedFile($path, $name, null, $error, true);
    }

    private function image(string $type = 'png', ?string $name = null): UploadedFile
    {
        return $this->upload(base64_decode(self::IMAGES[$type]), $name ?? "foto.{$type}");
    }

    /**
     * @return array<int, string>
     */
    private function storedPhotos(): array
    {
        return Storage::disk(AccountService::PHOTO_DISK)->allFiles();
    }

    /**
     * Conteúdo do quadro ao lado do nome: a foto ou as iniciais.
     */
    private function sidebarAvatar(): string
    {
        $html = $this->get(route('dashboard'))->assertOk()->getContent();

        $this->assertSame(1, preg_match('/<span class="avatar" aria-hidden="true">(.*?)<\/span>/su', $html, $avatar));

        return trim($avatar[1]);
    }

    private function userWithPhoto(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user)->put(route('account.update'), ['name' => $user->name, 'photo' => $this->image()]);

        return $user->refresh();
    }

    public function test_pagina_da_conta_exige_entrada(): void
    {
        $this->get(route('account.edit'))->assertRedirect(route('login'));
        $this->put(route('account.update'), ['name' => 'Outro'])->assertRedirect(route('login'));
        $this->get(route('account.photo'))->assertRedirect(route('login'));
        $this->delete(route('account.photo.destroy'))->assertRedirect(route('login'));
    }

    public function test_estudante_e_administrador_abrem_a_conta_pelo_nome_na_sidebar(): void
    {
        foreach ([User::factory()->create(), User::factory()->administrator()->create()] as $user) {
            $this->actingAs($user)->get(route('dashboard'))->assertOk()
                ->assertSee('href="'.route('account.edit').'"', false)
                ->assertDontSee('sidebar-user active', false);

            $html = $this->get(route('account.edit'))->assertOk()
                ->assertSee('value="'.e($user->name).'"', false)
                ->getContent();

            $this->assertMatchesRegularExpression('/<a class="sidebar-item sidebar-user active"[^>]*aria-current="page"/u', $html);
        }
    }

    public function test_pessoa_altera_o_proprio_nome_sem_mudar_o_resto_da_conta(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create(['name' => 'Carla Nunes']);
        $before = $user->only(['email', 'password', 'course_id']);

        $this->actingAs($user)->put(route('account.update'), [
            'name' => 'Ana Souza',
            'id' => $other->id,
            'email' => 'outro@example.com',
            'password' => 'outrasenha1',
            'role' => 'administrator',
            'is_active' => '0',
            'photo_path' => 'arquivo.png',
        ])->assertRedirect(route('account.edit'))->assertSessionHas('status', 'Conta atualizada.');

        $user->refresh();

        $this->assertSame('Ana Souza', $user->name);
        $this->assertSame($before, $user->only(['email', 'password', 'course_id']));
        $this->assertSame(UserRole::Student, $user->role);
        $this->assertTrue($user->is_active);
        $this->assertNull($user->photo_path);
        $this->assertSame('Carla Nunes', $other->refresh()->name);
    }

    public function test_nome_segue_as_regras_do_cadastro(): void
    {
        $user = User::factory()->create(['name' => 'Ana Souza']);
        $this->actingAs($user);

        $this->put(route('account.update'), ['name' => '  '])
            ->assertSessionHasErrors(['name' => 'Preencha o campo nome.']);
        $this->put(route('account.update'), ['name' => str_repeat('a', 256)])->assertSessionHasErrors('name');

        $this->assertSame('Ana Souza', $user->refresh()->name);
    }

    #[DataProvider('imageTypes')]
    public function test_pessoa_adiciona_foto_nos_formatos_aceitos(string $type, string $mimeType): void
    {
        $user = User::factory()->create(['name' => 'Ana Souza']);

        $this->actingAs($user)->put(route('account.update'), ['name' => 'Ana Souza', 'photo' => $this->image($type)])
            ->assertSessionHasNoErrors();

        $user->refresh();

        $this->assertSame([$user->photo_path], $this->storedPhotos());
        $this->assertStringEndsWith(".{$type}", $user->photo_path);

        $response = $this->get($user->photoUrl())->assertOk()
            ->assertHeader('Content-Type', $mimeType)
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->assertStringContainsString('private', $response->headers->get('Cache-Control'));
        $this->assertSame(base64_decode(self::IMAGES[$type]), $response->streamedContent());

        $this->assertSame('<img src="'.e($user->photoUrl()).'" alt="">', $this->sidebarAvatar());
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function imageTypes(): array
    {
        return [
            'JPG' => ['jpg', 'image/jpeg'],
            'PNG' => ['png', 'image/png'],
            'WebP' => ['webp', 'image/webp'],
        ];
    }

    public function test_nome_original_do_arquivo_nao_e_usado(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('account.update'), [
            'name' => $user->name,
            'photo' => $this->image('png', '../../minha foto.html'),
        ])->assertSessionHasNoErrors();

        $this->assertMatchesRegularExpression('/^account-photos\/[A-Za-z0-9]{40}\.png$/', $user->refresh()->photo_path);
    }

    #[DataProvider('invalidFiles')]
    public function test_arquivo_invalido_e_recusado_e_nada_muda(string $contents, string $name, int $error, string $message): void
    {
        $user = User::factory()->create(['name' => 'Ana Souza']);

        $this->actingAs($user)->put(route('account.update'), [
            'name' => 'Outro Nome',
            'photo' => $this->upload($contents, $name, $error),
        ])->assertSessionHasErrors(['photo' => $message]);

        $this->assertSame('Ana Souza', $user->refresh()->name);
        $this->assertNull($user->photo_path);
        $this->assertSame([], $this->storedPhotos());
    }

    /**
     * @return array<string, array{string, string, int, string}>
     */
    public static function invalidFiles(): array
    {
        $png = base64_decode(self::IMAGES['png']);
        $type = 'Escolha uma imagem JPG, PNG ou WebP.';

        return [
            'texto com nome de imagem' => ['<?php echo 1;', 'foto.png', UPLOAD_ERR_OK, $type],
            'imagem com nome de PHP' => [$png, 'foto.php', UPLOAD_ERR_OK, $type],
            'SVG' => ['<svg xmlns="http://www.w3.org/2000/svg" width="2" height="2"><script>alert(1)</script></svg>', 'foto.svg', UPLOAD_ERR_OK, $type],
            'GIF' => [base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7'), 'foto.gif', UPLOAD_ERR_OK, $type],
            'só o começo de um JPG' => ["\xFF\xD8\xFF\xE0\x00\x10JFIF\x00\x01", 'foto.jpg', UPLOAD_ERR_OK, 'Não foi possível ler esta imagem. Escolha outra foto.'],
            'mais de 2 MB' => [$png.str_repeat("\0", 2 * 1024 * 1024), 'foto.png', UPLOAD_ERR_OK, 'A foto pode ter no máximo 2 MB.'],
            'acima do limite do PHP' => [$png, 'foto.png', UPLOAD_ERR_INI_SIZE, 'A foto não foi enviada. Escolha uma imagem de até 2 MB.'],
        ];
    }

    public function test_trocar_a_foto_apaga_o_arquivo_anterior_e_muda_o_endereco(): void
    {
        $user = $this->userWithPhoto();
        $previousPath = $user->photo_path;
        $previousUrl = $user->photoUrl();

        $this->put(route('account.update'), ['name' => $user->name, 'photo' => $this->image('jpg')])->assertSessionHasNoErrors();
        $user->refresh();

        $this->assertNotSame($previousPath, $user->photo_path);
        $this->assertNotSame($previousUrl, $user->photoUrl());
        $this->assertSame([$user->photo_path], $this->storedPhotos());
    }

    public function test_salvar_so_o_nome_mantem_a_foto(): void
    {
        $user = $this->userWithPhoto();
        $path = $user->photo_path;

        $this->put(route('account.update'), ['name' => 'Ana Souza'])->assertSessionHasNoErrors();

        $this->assertSame($path, $user->refresh()->photo_path);
        $this->assertSame([$path], $this->storedPhotos());
    }

    public function test_remover_a_foto_volta_para_as_iniciais(): void
    {
        $user = $this->userWithPhoto();
        $this->get(route('account.edit'))->assertSee('Remover foto');

        $this->delete(route('account.photo.destroy'))
            ->assertRedirect(route('account.edit'))->assertSessionHas('status', 'Foto removida.');

        $this->assertNull($user->refresh()->photo_path);
        $this->assertSame([], $this->storedPhotos());

        $this->assertSame(e($user->initials()), $this->sidebarAvatar());
        $this->get(route('account.edit'))->assertDontSee('Remover foto');
        $this->get(route('account.photo'))->assertNotFound();
    }

    public function test_cada_pessoa_recebe_somente_a_propria_foto(): void
    {
        $url = $this->userWithPhoto()->photoUrl();

        $this->actingAs(User::factory()->create())->get($url)->assertNotFound();
    }

    public function test_conta_inativa_nao_altera_nada(): void
    {
        $user = User::factory()->inactive()->create(['name' => 'Ana Souza']);

        $this->actingAs($user)->put(route('account.update'), ['name' => 'Outro Nome'])->assertRedirect(route('login'));

        $this->assertSame('Ana Souza', $user->refresh()->name);
    }
}
