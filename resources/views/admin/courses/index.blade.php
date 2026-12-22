<x-layout title="Cursos">
    <x-page-header title="Cursos">
        <a class="btn btn-primary" href="{{ route('admin.courses.create') }}">Cadastrar curso</a>
    </x-page-header>

    <x-search-form :search="$search" label="Nome ou sigla" />

    @if ($courses->isEmpty())
        <p>{{ $search === '' ? 'Nenhum curso cadastrado.' : 'Nenhum curso encontrado para esta busca.' }}</p>
    @else
        <div class="panel table-responsive px-3 mb-3">
            <table class="table mb-0">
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
                            <td><a href="{{ route('admin.subjects.index', ['curso' => $course->id]) }}">{{ $course->subjects_count }}<span class="visually-hidden"> disciplinas de {{ $course->name }}</span></a></td>
                            <td>{{ $course->users_count }}</td>
                            <td><x-status-badge :active="$course->is_active" /></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.courses.edit', $course) }}">Editar<span class="visually-hidden"> {{ $course->name }}</span></a>
                                    <x-status-form :action="route('admin.courses.status', $course)" :active="$course->is_active" :name="$course->name" confirm="Inativar este curso? Ele deixa de aparecer no cadastro de estudantes e disciplinas, e nada é apagado." />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $courses->links() }}
    @endif
</x-layout>
