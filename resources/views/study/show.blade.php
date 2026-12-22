<x-layout :title="$item->name">
    <x-study.path :$item :$path :$isOwner />

    <div class="page-header">
        <div>
            <h1 class="text-break">{{ $item->name }}</h1>
            <p class="muted mt-2 mb-0">{{ $item->summary() }}@unless ($isOwner), de {{ $item->owner->name }}@endunless</p>
            @if ($isOwner)
                <p class="mt-2 mb-0">
                    <span @class(['status', 'status-active' => $viewers > 0])>
                        {{ match ($viewers) { 0 => 'Só você vê', 1 => 'Compartilhado com 1 pessoa', default => "Compartilhado com {$viewers} pessoas" } }}
                    </span>
                </p>
            @endif
        </div>
        <div class="row-actions flex-wrap">
            @if ($item->isDocument())
                <a class="btn btn-primary" href="{{ route('study.items.download', $item) }}">Baixar</a>
            @endif
            @if ($isOwner)
                <a class="btn btn-outline-secondary" href="{{ route('study.access.index', $item) }}">Compartilhar</a>
                <a class="btn btn-outline-secondary" href="{{ route('study.items.edit', $item) }}">Editar</a>
            @endif
        </div>
    </div>

    @if ($item->isNote())
        <div class="note-text">{{ $item->content }}</div>
    @elseif ($item->isDocument())
        <p>O arquivo é baixado para o seu aparelho com o nome {{ $item->downloadName() }}.</p>
    @else
        @if ($canAdd)
            <div class="mb-4"><x-study.new-item :subject="$item->subject" :folder="$item" /></div>
        @endif

        @if ($items->isEmpty())
            <x-empty-state title="Esta pasta está vazia">
                <p>{{ $canAdd ? 'Envie um documento, escreva uma nota ou crie outra pasta aqui dentro.' : 'O que for colocado nela aparece aqui.' }}</p>
            </x-empty-state>
        @else
            <x-study.items :$items :$isOwner :folder-is-shared="$viewers > 0" />
        @endif
    @endif
</x-layout>
