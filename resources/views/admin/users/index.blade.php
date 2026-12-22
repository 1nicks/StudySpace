<x-layout title="Usuários">
    <x-page-header title="Usuários">
        <a class="btn btn-primary" href="{{ route('admin.users.create') }}">Cadastrar usuário</a>
    </x-page-header>

    <div class="list">
        <x-search-form :search="$search" label="Nome ou e-mail" />

        @if ($users->isEmpty())
            <x-empty-state title="Nenhum usuário encontrado">
                <p>Confira o nome ou o e-mail, ou <a href="{{ route('admin.users.index') }}">veja todos os usuários</a>.</p>
            </x-empty-state>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Nome</th>
                            <th scope="col">E-mail</th>
                            <th scope="col">Perfil</th>
                            <th scope="col">Curso</th>
                            <th scope="col">Cadastro</th>
                            <th scope="col">Situação</th>
                            <th scope="col">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->role->label() }}</td>
                                <td class="cell-course">{{ $user->course?->name ?? 'Sem curso' }}</td>
                                <td>{{ $user->created_at?->format('d/m/Y') }}</td>
                                <td><x-status-badge :active="$user->is_active" /></td>
                                <td>
                                    <div class="row-actions">
                                        <a class="btn btn-row" href="{{ route('admin.users.edit', $user) }}">Editar<span class="visually-hidden"> {{ $user->name }}</span></a>
                                        @can('changeStatus', $user)
                                            <x-status-form :action="route('admin.users.status', $user)" :active="$user->is_active" :name="$user->name" confirm="Inativar este usuário? Ele perde o acesso à plataforma, e nada é apagado." />
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{ $users->links() }}
</x-layout>
