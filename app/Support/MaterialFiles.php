<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Regras dos arquivos enviados, pelo administrador ou pelo estudante: formatos,
 * limite, gravação no disco privado, download e tamanho por extenso.
 */
class MaterialFiles
{
    /**
     * Disco privado: o arquivo só sai pela aplicação, depois da Policy.
     */
    public const DISK = 'local';

    public const EXTENSIONS = [
        'pdf', 'doc', 'docx', 'odt', 'ppt', 'pptx', 'odp', 'xls', 'xlsx', 'ods', 'csv', 'txt', 'png', 'jpg', 'jpeg', 'zip',
    ];

    /**
     * Tipos que o PHP reconhece no conteúdo desses formatos. Os arquivos do
     * Office aparecem às vezes com o tipo genérico do pacote em que são gravados.
     */
    public const MIME_TYPES = [
        'application/pdf',
        'application/msword',
        'application/vnd.ms-excel',
        'application/vnd.ms-office',
        'application/vnd.ms-powerpoint',
        'application/x-ole-storage',
        'application/CDFV2',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.oasis.opendocument.text',
        'application/vnd.oasis.opendocument.presentation',
        'application/vnd.oasis.opendocument.spreadsheet',
        'application/zip',
        'application/x-zip-compressed',
        'application/csv',
        'image/jpeg',
        'image/png',
        'text/*',
    ];

    private const MAX_BYTES = 20 * 1024 * 1024;

    /**
     * O limite do StudySpace, ou o do PHP quando ele for menor. Assim a tela
     * nunca promete um tamanho que o servidor recusa.
     */
    public static function maxBytes(): int
    {
        return (int) min(self::MAX_BYTES, UploadedFile::getMaxFilesize());
    }

    public static function maxKilobytes(): int
    {
        return intdiv(self::maxBytes(), 1024);
    }

    public static function formatSize(int $bytes): string
    {
        $megabyte = 1024 * 1024;

        if ($bytes < $megabyte) {
            return max(1, (int) ceil($bytes / 1024)).' KB';
        }

        return str_replace(',0', '', number_format($bytes / $megabyte, 1, ',', '')).' MB';
    }

    /**
     * Regras do campo de arquivo em qualquer formulário.
     *
     * @return array<int, string>
     */
    public static function rules(bool $required = true): array
    {
        return [
            $required ? 'required' : 'nullable',
            'file',
            'extensions:'.implode(',', self::EXTENSIONS),
            'mimetypes:'.implode(',', self::MIME_TYPES),
            'max:'.self::maxKilobytes(),
        ];
    }

    /**
     * Mensagens das regras acima, para um campo chamado file.
     *
     * @return array<string, string>
     */
    public static function messages(): array
    {
        $tooLarge = 'O arquivo passa do limite de '.self::formatSize(self::maxBytes()).'.';
        $wrongFormat = 'O formato deste arquivo não é aceito. Use um destes: '.implode(', ', self::EXTENSIONS).'.';

        return [
            'file.required' => 'Escolha um arquivo.',
            'file.max' => $tooLarge,
            'file.uploaded' => $tooLarge,
            'file.extensions' => $wrongFormat,
            'file.mimetypes' => $wrongFormat,
        ];
    }

    /**
     * Grava o arquivo com um nome sorteado e devolve as colunas que o descrevem.
     *
     * @return array{file_path: string, file_name: string, file_size: int}
     */
    public static function store(UploadedFile $file, string $directory): array
    {
        $path = $file->store($directory, self::DISK);
        throw_if($path === false, RuntimeException::class, 'Não foi possível gravar o arquivo.');

        return [
            'file_path' => $path,
            'file_name' => self::cleanName($file),
            'file_size' => $file->getSize(),
        ];
    }

    /**
     * O arquivo é sempre baixado, nunca aberto como página do StudySpace.
     */
    public static function download(string $path, string $name): StreamedResponse
    {
        $disk = Storage::disk(self::DISK);

        abort_unless($disk->exists($path), 404);

        return $disk->download($path, $name, ['X-Content-Type-Options' => 'nosniff']);
    }

    /**
     * Nome mostrado no download, sem caracteres de controle e dentro da coluna.
     */
    private static function cleanName(UploadedFile $file): string
    {
        $name = preg_replace('/[[:cntrl:]\/\\\\]/u', '', $file->getClientOriginalName()) ?? '';
        $extension = Str::lower($file->getClientOriginalExtension());
        $base = Str::substr(Str::beforeLast($name, '.'), 0, 200);

        return ($base === '' ? 'material' : $base).'.'.$extension;
    }
}
