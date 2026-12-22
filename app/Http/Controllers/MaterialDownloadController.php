<?php

namespace App\Http\Controllers;

use App\Enums\MaterialType;
use App\Models\Material;
use App\Support\MaterialFiles;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MaterialDownloadController extends Controller
{
    public function __invoke(Material $material): StreamedResponse
    {
        Gate::authorize('view', $material);

        abort_unless($material->type === MaterialType::File, 404);

        return MaterialFiles::download($material->file_path, $material->file_name);
    }
}
