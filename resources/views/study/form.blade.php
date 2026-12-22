@php
    use App\Enums\StudyItemType;
    use App\Services\StudyItemService;
    use App\Support\MaterialFiles;
    use App\Support\StudyArea;

    $title = match ($type) {
        StudyItemType::Folder => $item ? 'Editar pasta' : 'Criar pasta',
        StudyItemType::Document => $item ? 'Editar documento' : 'Enviar documento',
        StudyItemType::Note => $item ? 'Editar nota' : 'Escrever nota',
    };
    $submit = $item ? 'Salvar' : match ($type) {
        StudyItemType::Folder => 'Criar pasta',
        StudyItemType::Document => 'Enviar',
        StudyItemType::Note => 'Salvar nota',
    };
    $back = match (true) {
        $item?->isNote() => route('study.items.show', $item),
        isset($destinations[$parentId]) => route('study.items.show', $parentId),
        default => StudyArea::url(auth()->user(), $subject),
    };
    $limit = MaterialFiles::formatSize(MaterialFiles::maxBytes());
    $quota = MaterialFiles::formatSize(StudyItemService::quotaBytes());
@endphp

<x-layout :title="$title">
    <div class="page-header">
        <div>
            <h1>{{ $title }}</h1>
            <p class="muted mt-2 mb-0">{{ $subject->name }}</p>
        </div>
    </div>

    <form @class(['form-page', 'form-page-note' => $type === StudyItemType::Note]) method="POST" enctype="multipart/form-data" action="{{ $item ? route('study.items.update', $item) : route('study.store', $subject) }}">
        @csrf
        @if ($item)
            @method('PUT')
        @else
            <input type="hidden" name="type" value="{{ $type->value }}">
        @endif

        @if ($type === StudyItemType::Document && ! $item)
            <x-forms.input
                name="file"
                label="Arquivo"
                type="file"
                :hint="'PDF, Word, PowerPoint, Excel, OpenDocument, CSV, TXT, PNG, JPG ou ZIP, com até '.$limit.'.'"
                :accept="'.'.implode(',.', MaterialFiles::EXTENSIONS)"
                :data-max-bytes="MaterialFiles::maxBytes()"
                :data-max-message="'O arquivo passa do limite de '.$limit.'.'"
                required
            />
            <p class="muted">
                @if ($usedBytes > 0)
                    Você usa {{ MaterialFiles::formatSize($usedBytes) }} dos {{ $quota }} do seu espaço, contando os documentos removidos.
                @else
                    Você tem {{ $quota }} para guardar documentos, somando todas as disciplinas.
                @endif
            </p>
            <x-forms.input name="name" label="Nome (opcional)" maxlength="150" hint="Em branco, fica o nome do arquivo." />
        @else
            <x-forms.input name="name" label="Nome" :value="$item?->name" maxlength="150" required />
        @endif

        @if ($type === StudyItemType::Note)
            <x-forms.textarea name="content" label="Texto" :value="$item?->content" rows="14" maxlength="20000" required />
        @endif

        @if ($destinations !== [])
            <x-forms.select name="parent_id" label="Onde guardar" :options="$destinations" :value="$parentId" placeholder="Fora de pastas" />
            <p class="muted">Se a pasta escolhida for compartilhada, quem a vê também passa a ver este item.</p>
        @endif

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ $submit }}</button>
            <a class="btn btn-outline-secondary" href="{{ $back }}">Cancelar</a>
        </div>
    </form>
</x-layout>
