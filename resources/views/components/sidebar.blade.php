{{--
    No computador, fica à esquerda e alterna entre aberta e recolhida (resources/js/sidebar.js).
    Em telas menores, vira um menu que abre pelo botão do topo.
--}}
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
            <div class="sidebar-top d-none d-lg-flex">
                <a class="sidebar-brand navbar-brand" href="{{ route('dashboard') }}">StudySpace</a>
                <button type="button" class="sidebar-toggle" data-sidebar-toggle aria-label="Expandir a sidebar" aria-controls="menu-lateral" aria-expanded="true">
                    <x-icon name="sidebar" />
                </button>
            </div>

            <nav aria-label="Navegação principal">
                <ul class="nav flex-column">
                    <x-nav-item route="dashboard" active="dashboard" icon="dashboard">Painel</x-nav-item>

                    @can('viewAny', App\Models\Course::class)
                        <x-nav-item route="admin.courses.index" active="admin.courses.*" icon="courses">Cursos</x-nav-item>
                    @endcan
                    @can('viewAny', App\Models\Subject::class)
                        <x-nav-item route="admin.subjects.index" active="admin.subjects.*" icon="subjects">Disciplinas</x-nav-item>
                    @endcan
                    @can('viewAny', App\Models\User::class)
                        <x-nav-item route="admin.users.index" active="admin.users.*" icon="users">Usuários</x-nav-item>
                    @endcan
                </ul>
            </nav>

            <div class="sidebar-account">
                <div class="sidebar-user sidebar-label">
                    <p class="mb-0 text-break">{{ auth()->user()->name }}</p>
                    <p class="small text-body-secondary mb-0">{{ auth()->user()->role->label() }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-item sidebar-logout">
                        <x-icon name="logout" />
                        <span class="sidebar-label">Sair</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
