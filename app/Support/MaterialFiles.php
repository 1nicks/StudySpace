<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

/**
 * Regras dos arquivos enviados como material: formatos, limite e tamanho por extenso.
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
}
