<?php

namespace App\Enums;

enum StudyItemType: string
{
    case Folder = 'folder';
    case Document = 'document';
    case Note = 'note';

    public function label(): string
    {
        return match ($this) {
            self::Folder => 'Pasta',
            self::Document => 'Documento',
            self::Note => 'Nota',
        };
    }

    /**
     * Nome usado nos endereços, como em ?tipo=nota.
     */
    public function slug(): string
    {
        return match ($this) {
            self::Folder => 'pasta',
            self::Document => 'documento',
            self::Note => 'nota',
        };
    }

    /**
     * Nome do ícone em resources/views/components/icon.blade.php.
     */
    public function icon(): string
    {
        return match ($this) {
            self::Folder => 'folder',
            self::Document => 'file',
            self::Note => 'text',
        };
    }

    public static function fromSlug(string $slug): ?self
    {
        foreach (self::cases() as $type) {
            if ($type->slug() === $slug) {
                return $type;
            }
        }

        return null;
    }
}
