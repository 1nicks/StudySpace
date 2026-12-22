<x-layout :title="'Removidos de '.$subject->name">
    <p class="back-link"><a href="{{ App\Support\StudyArea::url(auth()->user(), $subject) }}">{{ $subject->name }}</a></p>
    <x-page-header title="Removidos" />

    @if ($items->isEmpty())
        <x-empty-state title="Nada removido nesta disciplina">
            <p>O que você remover fica guardado aqui, e pode voltar quando você quiser.</p>
        </x-empty-state>
    @else
        <p>Só você vê esta lista. Ao restaurar, o item volta para o lugar em que estava, e quem tinha acesso volta a ver. Os documentos daqui continuam ocupando o seu espaço.</p>

        <ul class="item-list">
            @foreach ($items as $item)
                <li>
                    <x-icon :name="$item->type->icon()" />
                    <div class="item-body">
                        <p class="item-name">{{ $item->name }}</p>
                        <p class="muted">{{ $item->type->label() }} removid{{ $item->isDocument() ? 'o' : 'a' }} em {{ $item->deleted_at->format('d/m/Y') }}</p>
                    </div>
                    <form class="row-actions" method="POST" action="{{ route('study.items.restore', $item) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-row">Restaurar<span class="visually-hidden"> {{ $item->name }}</span></button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif
</x-layout>
