@php
    $title = $user->exists ? 'Editar usuário' : 'Cadastrar usuário';
    $canChangeRole = ! $user->exists || auth()->user()->can('changeRole', $user);
@endphp

<x-layout :title="$title">
    <x-page-header :title="$title" />

    <form class="panel panel-form p-4" method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
        @csrf
        @if ($user->exists)
            @method('PUT')
        @endif

        <x-forms.input name="name" label="Nome completo" :value="$user->name" maxlength="255" autocomplete="off" required />
        <x-forms.input name="email" label="E-mail" type="email" :value="$user->email" maxlength="255" autocomplete="off" required />

        @if ($canChangeRole)
            <x-forms.select name="role" label="Perfil" :options="collect($roles)->mapWithKeys(fn ($role) => [$role->value => $role->label()])" :value="$user->role->value" data-role-select required />

            <div data-course-field>
                <x-forms.select name="course_id" label="Curso" :options="$courses->pluck('name', 'id')" :value="$user->course_id" placeholder="Selecione o curso" />
            </div>
        @else
            <input type="hidden" name="role" value="{{ $user->role->value }}">
            <p class="text-body-secondary">Perfil: {{ $user->role->label() }}. Você não pode alterar o próprio perfil.</p>
        @endif

        @unless ($user->exists)
            <x-forms.input name="password" label="Senha inicial" type="password" hint="Use pelo menos 8 caracteres, com letras e números." autocomplete="new-password" required />
            <x-forms.input name="password_confirmation" label="Repita a senha inicial" type="password" autocomplete="new-password" required />
        @endunless

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary">Salvar</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">Cancelar</a>
        </div>
    </form>
</x-layout>
