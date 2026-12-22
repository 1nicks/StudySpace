<x-layout title="Usuários">
    <x-page-header title="Usuários">
        <a class="btn btn-primary" href="{{ route('admin.users.create') }}">Cadastrar usuário</a>
    </x-page-header>

    <x-search-form :search="$search" label="Nome ou e-mail" />

    @if ($users->isEmpty())
        <p>Nenhum usuário encontrado para esta busca.</p>
    @else
        <div class="panel table-responsive px-3 mb-3">
            <table class="table mb-0">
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
                            <td>{{ $user->course?->name ?? 'Sem curso' }}</td>
                            <td>{{ $user->created_at?->format('d/m/Y') }}</td>
                            <td><x-status-badge :active="$user->is_active" /></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.users.edit', $user) }}">Editar<span class="visually-hidden"> {{ $user->name }}</span></a>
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
        {{ $users->links() }}
    @endif
</x-layout>
