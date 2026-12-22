@php
    use App\Enums\MaterialType;
    use App\Support\MaterialFiles;

    $title = $material->exists ? 'Editar material' : 'Cadastrar material';
    $limit = MaterialFiles::formatSize(MaterialFiles::maxBytes());
    $formats = 'PDF, Word, PowerPoint, Excel, OpenDocument, CSV, TXT, PNG, JPG ou ZIP';
@endphp

<x-layout :title="$title">
    <div class="page-header">
        <div>
            <h1>{{ $title }}</h1>
            <p class="muted mt-2 mb-0">{{ $subject->name }}</p>
        </div>
    </div>

    <form class="form-page" method="POST" enctype="multipart/form-data" action="{{ $material->exists ? route('admin.subjects.materials.update', $material) : route('admin.subjects.materials.store', $subject) }}">
        @csrf
        @if ($material->exists)
            @method('PUT')
        @else
            <x-forms.select name="type" label="Tipo" :options="collect($types)->mapWithKeys(fn ($type) => [$type->value => $type->label()])" :value="MaterialType::Link->value" data-material-type required />
        @endif

        <x-forms.input name="title" label="Título" :value="$material->title" maxlength="150" required />
        <x-forms.textarea name="description" label="Descrição (opcional)" :value="$material->description" rows="2" maxlength="500" />

        @if (in_array(MaterialType::Link, $types, true))
            <div data-material-field="link">
                <x-forms.input name="url" label="Endereço do link" type="url" :value="$material->url" maxlength="2048" placeholder="https://" />
            </div>
        @endif

        @if (in_array(MaterialType::File, $types, true))
            <div data-material-field="file">
                @if ($material->exists)
                    <p>Arquivo atual: <a href="{{ route('materials.download', $material) }}">{{ $material->file_name }}</a> ({{ $material->summary() }})</p>
                @endif
                <x-forms.input
                    name="file"
                    :label="$material->exists ? 'Trocar o arquivo (opcional)' : 'Arquivo'"
                    type="file"
                    :hint="$formats.', com até '.$limit.'.'"
                    :accept="'.'.implode(',.', MaterialFiles::EXTENSIONS)"
                    :data-max-bytes="MaterialFiles::maxBytes()"
                    :data-max-message="'O arquivo passa do limite de '.$limit.'.'"
                />
            </div>
        @endif

        @if (in_array(MaterialType::Text, $types, true))
            <div data-material-field="text">
                <x-forms.textarea name="content" label="Texto" :value="$material->content" rows="12" maxlength="20000" hint="As quebras de linha são mantidas." />
            </div>
        @endif

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Salvar</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.subjects.materials.index', $subject) }}">Cancelar</a>
        </div>
    </form>
</x-layout>
