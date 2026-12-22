@php($title = $subject->exists ? 'Editar disciplina' : 'Cadastrar disciplina')

<x-layout :title="$title">
    <x-page-header :title="$title" />

    @if ($courses->isEmpty())
        <x-empty-state title="Falta um curso ativo">
            <p>Toda disciplina pertence a um curso. Cadastre ou ative um curso antes da primeira disciplina.</p>
            <a class="btn btn-primary" href="{{ route('admin.courses.create') }}">Cadastrar curso</a>
        </x-empty-state>
    @else
        <form class="form-page" method="POST" action="{{ $subject->exists ? route('admin.subjects.update', $subject) : route('admin.subjects.store') }}">
            @csrf
            @if ($subject->exists)
                @method('PUT')
            @endif

            <x-forms.select name="course_id" label="Curso" :options="$courses->pluck('name', 'id')" :value="$subject->course_id" placeholder="Selecione o curso" required />
            <x-forms.input name="name" label="Nome" :value="$subject->name" maxlength="150" required />
            <x-forms.input name="code" label="Código (opcional)" :value="$subject->code" maxlength="30" />
            <x-forms.input name="term" label="Período (opcional)" type="number" :value="$subject->term" min="1" max="20" />
            <x-forms.input name="workload_hours" label="Carga horária em horas (opcional)" type="number" :value="$subject->workload_hours" min="1" max="2000" />

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.subjects.index') }}">Cancelar</a>
            </div>
        </form>
    @endif
</x-layout>
