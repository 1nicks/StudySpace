@props(['subject', 'items', 'removedCount'])

{{-- Itens pessoais de quem está conectado, na página da disciplina e na lista avulsa. --}}
@php($canAdd = auth()->user()->can('create', [App\Models\StudyItem::class, $subject]))

<section class="study-area" id="meus-materiais" aria-labelledby="meus-materiais-titulo">
    <div class="section-header">
        <h2 id="meus-materiais-titulo">Meus materiais</h2>
        @if ($canAdd && $items->isNotEmpty())
            <x-study.new-item :$subject />
        @endif
    </div>

    @if ($items->isEmpty())
        <x-empty-state title="Guarde aqui o que é seu" heading="h3">
            <p>Documentos, notas e pastas desta disciplina ficam visíveis só para você. Se quiser, convide outra pessoa para ver um item.</p>
            @if ($canAdd)
                <x-study.new-item :$subject />
            @endif
        </x-empty-state>
    @else
        <x-study.items :$items />
    @endif

    @if ($removedCount > 0)
        <p class="mt-3 mb-0"><a href="{{ route('study.removed', $subject) }}">Ver removidos ({{ $removedCount }})</a></p>
    @endif
</section>
