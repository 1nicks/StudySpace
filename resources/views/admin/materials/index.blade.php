<x-layout :title="'Materiais de '.$subject->name">
    <p class="back-link"><a href="{{ route('admin.subjects.index', ['curso' => $subject->course_id]) }}">Disciplinas de {{ $subject->course->name }}</a></p>

    <div class="page-header">
        <div>
            <h1>Materiais de {{ $subject->name }}</h1>
            <p class="muted mt-2 mb-0">Os materiais ativos aparecem nesta ordem para os estudantes do curso.</p>
        </div>
        @if ($materials->isNotEmpty())
            <a class="btn btn-primary" href="{{ route('admin.subjects.materials.create', $subject) }}">Cadastrar material</a>
        @endif
    </div>

    @unless ($subject->is_active)
        <p class="notice">Esta disciplina está inativa. Os estudantes só veem os materiais quando ela for ativada.</p>
    @endunless

    <div class="list">
        @if ($materials->isEmpty())
            <x-empty-state title="Nenhum material cadastrado">
                <p>Publique um link, um arquivo ou um texto. Ele aparece para os estudantes do curso assim que for salvo.</p>
                <a class="btn btn-primary" href="{{ route('admin.subjects.materials.create', $subject) }}">Cadastrar material</a>
            </x-empty-state>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Material</th>
                            <th scope="col">Tipo</th>
                            <th scope="col">Situação</th>
                            <th scope="col">Ordem</th>
                            <th scope="col">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($materials as $material)
                            <tr>
                                <td class="text-break">{{ $material->title }}</td>
                                <td>
                                    {{ $material->type->label() }}
                                    @if ($material->summary())
                                        <span class="cell-detail">{{ $material->summary() }}</span>
                                    @endif
                                </td>
                                <td><x-status-badge :active="$material->is_active" /></td>
                                <td>
                                    <div class="row-actions">
                                        <x-move-form :action="route('admin.subjects.materials.move', $material)" direction="up" :name="$material->title" :enabled="! $loop->first" />
                                        <x-move-form :action="route('admin.subjects.materials.move', $material)" direction="down" :name="$material->title" :enabled="! $loop->last" />
                                    </div>
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a class="btn btn-row" href="{{ route('admin.subjects.materials.edit', $material) }}">Editar<span class="visually-hidden"> {{ $material->title }}</span></a>
                                        <x-status-form :action="route('admin.subjects.materials.status', $material)" :active="$material->is_active" :name="$material->title" confirm="Inativar este material? Ele deixa de aparecer para os estudantes, e nada é apagado." />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-layout>
