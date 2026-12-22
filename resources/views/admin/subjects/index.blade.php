<x-layout title="Disciplinas">
    <x-page-header title="Disciplinas">
        <a class="btn btn-primary" href="{{ route('admin.subjects.create', array_filter(['curso' => $courseId])) }}">Cadastrar disciplina</a>
    </x-page-header>

    <x-search-form :search="$search" label="Nome ou código">
        <div class="col-12 col-sm-4">
            <label class="form-label" for="curso">Curso</label>
            <select class="form-select" id="curso" name="curso">
                <option value="">Todos os cursos</option>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected($courseId === $course->id)>{{ $course->name }}</option>
                @endforeach
            </select>
        </div>
    </x-search-form>

    @if ($subjects->isEmpty())
        <p>{{ $search === '' && $courseId === 0 ? 'Nenhuma disciplina cadastrada.' : 'Nenhuma disciplina encontrada para esta busca.' }}</p>
    @else
        <div class="panel table-responsive px-3 mb-3">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th scope="col">Disciplina</th>
                        <th scope="col">Código</th>
                        <th scope="col">Curso</th>
                        <th scope="col">Período</th>
                        <th scope="col">Situação</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($subjects as $subject)
                        <tr>
                            <td>{{ $subject->name }}</td>
                            <td>{{ $subject->code ?? 'Sem código' }}</td>
                            <td>{{ $subject->course->name }}</td>
                            <td>{{ $subject->term ? "{$subject->term}º" : 'Não definido' }}</td>
                            <td><x-status-badge :active="$subject->is_active" feminine /></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.subjects.edit', $subject) }}">Editar<span class="visually-hidden"> {{ $subject->name }}</span></a>
                                    <x-status-form :action="route('admin.subjects.status', $subject)" :active="$subject->is_active" :name="$subject->name" confirm="Inativar esta disciplina? Ela deixa de aparecer para os estudantes, e nada é apagado." />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $subjects->links() }}
    @endif
</x-layout>
