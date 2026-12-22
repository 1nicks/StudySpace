<x-layout title="Cursos">
    <x-page-header title="Cursos">
        <a class="btn btn-primary" href="{{ route('admin.courses.create') }}">Cadastrar curso</a>
    </x-page-header>

    <div class="list">
        <x-search-form :search="$search" label="Nome ou sigla" />

        @if ($courses->isEmpty())
            <x-empty-state :title="$search === '' ? 'Nenhum curso cadastrado' : 'Nenhum curso encontrado'">
                @if ($search === '')
                    <p>Cadastre o primeiro curso para abrir o cadastro de estudantes e montar a grade dele.</p>
                @else
                    <p>Confira o nome ou a sigla, ou <a href="{{ route('admin.courses.index') }}">veja todos os cursos</a>.</p>
                @endif
            </x-empty-state>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Curso</th>
                            <th scope="col">Sigla</th>
                            <th scope="col">Disciplinas</th>
                            <th scope="col">Usuários</th>
                            <th scope="col">Situação</th>
                            <th scope="col">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($courses as $course)
                            <tr>
                                <td>{{ $course->name }}</td>
                                <td>{{ $course->acronym ?? 'Sem sigla' }}</td>
                                <td><a class="link" href="{{ route('admin.subjects.index', ['curso' => $course->id]) }}">{{ $course->subjects_count }}<span class="visually-hidden"> disciplinas de {{ $course->name }}</span></a></td>
                                <td>{{ $course->users_count }}</td>
                                <td><x-status-badge :active="$course->is_active" /></td>
                                <td>
                                    <div class="row-actions">
                                        <a class="btn btn-row" href="{{ route('admin.courses.edit', $course) }}">Editar<span class="visually-hidden"> {{ $course->name }}</span></a>
                                        <x-status-form :action="route('admin.courses.status', $course)" :active="$course->is_active" :name="$course->name" confirm="Inativar este curso? Ele deixa de aparecer no cadastro de estudantes e disciplinas, e nada é apagado." />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{ $courses->links() }}
</x-layout>
