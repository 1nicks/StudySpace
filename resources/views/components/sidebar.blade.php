{{-- Fixa à esquerda no computador. Em telas menores, vira um menu que abre pelo botão do topo. --}}
<header class="topbar d-lg-none">
    <a class="navbar-brand" href="{{ route('dashboard') }}">StudySpace</a>
    <button class="btn btn-outline-secondary" type="button" data-bs-toggle="offcanvas" data-bs-target="#menu-lateral" aria-controls="menu-lateral">Menu</button>
</header>

<div class="sidebar">
    <div class="offcanvas-lg offcanvas-start" id="menu-lateral" tabindex="-1" aria-labelledby="menu-lateral-titulo">
        <div class="offcanvas-header">
            <p class="offcanvas-title navbar-brand mb-0" id="menu-lateral-titulo">Menu</p>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#menu-lateral" aria-label="Fechar o menu"></button>
        </div>

        <div class="offcanvas-body">
            <a class="sidebar-brand navbar-brand d-none d-lg-block" href="{{ route('dashboard') }}">StudySpace</a>

            <nav aria-label="Navegação principal">
                <ul class="nav flex-column">
                    <x-nav-item route="dashboard" active="dashboard">Painel</x-nav-item>

                    @can('viewAny', App\Models\Course::class)
                        <x-nav-item route="admin.courses.index" active="admin.courses.*">Cursos</x-nav-item>
                    @endcan
                    @can('viewAny', App\Models\Subject::class)
                        <x-nav-item route="admin.subjects.index" active="admin.subjects.*">Disciplinas</x-nav-item>
                    @endcan
                    @can('viewAny', App\Models\User::class)
                        <x-nav-item route="admin.users.index" active="admin.users.*">Usuários</x-nav-item>
                    @endcan
                </ul>
            </nav>

            <div class="sidebar-account">
                <p class="mb-0 text-break">{{ auth()->user()->name }}</p>
                <p class="small text-body-secondary mb-3">{{ auth()->user()->role->label() }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Sair</button>
                </form>
            </div>
        </div>
    </div>
</div>
