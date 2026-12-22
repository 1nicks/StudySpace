@props(['subject', 'folder' => null])

@php
    use App\Enums\StudyItemType;

    $link = fn (StudyItemType $type) => route('study.create', array_filter(['subject' => $subject->id, 'tipo' => $type->slug(), 'pasta' => $folder?->id]));
    $fitsFolder = ! $folder || $folder->ancestors()->count() + 1 < App\Services\StudyItemService::MAX_DEPTH;
@endphp

<div class="new-item">
    <a class="btn btn-primary" href="{{ $link(StudyItemType::Document) }}">Enviar documento</a>
    <a class="btn btn-outline-secondary" href="{{ $link(StudyItemType::Note) }}">Escrever nota</a>
    @if ($fitsFolder)
        <a class="btn btn-outline-secondary" href="{{ $link(StudyItemType::Folder) }}">Criar pasta</a>
    @endif
</div>
