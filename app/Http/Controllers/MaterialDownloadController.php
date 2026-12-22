<?php

namespace App\Http\Controllers;

use App\Enums\MaterialType;
use App\Models\Material;
use App\Support\MaterialFiles;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MaterialDownloadController extends Controller
{
    /**
     * O arquivo é sempre baixado, nunca aberto como página do StudySpace.
     */
    public function __invoke(Material $material): StreamedResponse
    {
        Gate::authorize('view', $material);

        $disk = Storage::disk(MaterialFiles::DISK);

        abort_unless($material->type === MaterialType::File && $disk->exists($material->file_path), 404);

        return $disk->download($material->file_path, $material->file_name, ['X-Content-Type-Options' => 'nosniff']);
    }
}
