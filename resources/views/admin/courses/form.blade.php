@php($title = $course->exists ? 'Editar curso' : 'Cadastrar curso')

<x-layout :title="$title">
    <x-page-header :title="$title" />

    <form class="panel panel-form p-4" method="POST" action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}">
        @csrf
        @if ($course->exists)
            @method('PUT')
        @endif

        <x-forms.input name="name" label="Nome" :value="$course->name" maxlength="150" required />
        <x-forms.input name="acronym" label="Sigla (opcional)" :value="$course->acronym" maxlength="20" />

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary">Salvar</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.courses.index') }}">Cancelar</a>
        </div>
    </form>
</x-layout>
