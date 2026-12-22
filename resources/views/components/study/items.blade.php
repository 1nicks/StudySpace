@props(['items', 'isOwner' => true, 'folderIsShared' => false])

{{-- Pastas, documentos e notas. Quem foi convidado vê e baixa. As outras ações são do dono. --}}
<ul class="item-list">
    @foreach ($items as $item)
        <li>
            <x-icon :name="$item->type->icon()" />
            <div class="item-body">
                <a class="link" href="{{ route('study.items.show', $item) }}">{{ $item->name }}</a>
                <p class="muted">{{ $item->summary() }}</p>
                @if ($isOwner)
                    @php($isShared = $folderIsShared || $item->accepted_shares_count)
                    <p><span @class(['status', 'status-active' => $isShared])>{{ $item->audienceSummary($folderIsShared) }}</span></p>
                @endif
            </div>
            @if ($isOwner || $item->isDocument())
                <div class="row-actions">
                    @if ($item->isDocument())
                        <a class="btn btn-row" href="{{ route('study.items.download', $item) }}">Baixar<span class="visually-hidden"> {{ $item->name }}</span></a>
                    @endif
                    @if ($isOwner)
                        <a class="btn btn-row" href="{{ route('study.access.index', $item) }}">Compartilhar<span class="visually-hidden"> {{ $item->name }}</span></a>
                        <a class="btn btn-row" href="{{ route('study.items.edit', $item) }}">Editar<span class="visually-hidden"> {{ $item->name }}</span></a>
                        <x-study.remove-form :$item />
                    @endif
                </div>
            @endif
        </li>
    @endforeach
</ul>
