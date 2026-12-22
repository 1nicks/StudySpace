<x-layout title="Disciplinas">
    <x-page-header title="Disciplinas">
        <a class="btn btn-primary" href="{{ route('admin.subjects.create', array_filter(['curso' => $courseId])) }}">Cadastrar disciplina</a>
    </x-page-header>

    <div class="list">
        <x-search-form :search="$search" label="Nome ou código">
            <div>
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
            <x-empty-state :title="$search === '' && $courseId === 0 ? 'Nenhuma disciplina cadastrada' : 'Nenhuma disciplina encontrada'">
                @if ($search === '' && $courseId === 0)
                    <p>Cadastre uma disciplina com o período e a carga horária para ela entrar na grade do curso.</p>
                @else
                    <p>Confira a busca e o curso, ou <a href="{{ route('admin.subjects.index') }}">veja todas as disciplinas</a>.</p>
                @endif
            </x-empty-state>
        @else
            <div class="table-responsive">
                <table class="table">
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
                                    <div class="row-actions">
                                        <a class="btn btn-row" href="{{ route('admin.subjects.edit', $subject) }}">Editar<span class="visually-hidden"> {{ $subject->name }}</span></a>
                                        <a class="btn btn-row" href="{{ route('admin.subjects.materials.index', $subject) }}">Materiais ({{ $subject->materials_count }})<span class="visually-hidden"> de {{ $subject->name }}</span></a>
                                        <x-status-form :action="route('admin.subjects.status', $subject)" :active="$subject->is_active" :name="$subject->name" confirm="Inativar esta disciplina? Ela deixa de aparecer para os estudantes, e nada é apagado." />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{ $subjects->links() }}
</x-layout>
