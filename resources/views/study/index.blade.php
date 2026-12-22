<x-layout :title="'Meus materiais de '.$subject->name">
    <p class="back-link"><a href="{{ route('dashboard') }}">Painel</a></p>
    <x-page-header :title="$subject->name" />

    @cannot('create', [App\Models\StudyItem::class, $subject])
        <p class="notice">Esta disciplina não está mais na sua grade. O que você guardou continua aqui, mas não dá para adicionar itens novos.</p>
    @endcannot

    <x-study.area :$subject :$items :$removedCount />
</x-layout>
