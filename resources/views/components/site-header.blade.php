<header class="site-header">
    <div class="brand-bar"></div>

    <nav class="navbar navbar-expand-lg" aria-label="Navegação principal">
        <div class="container">
            <a class="navbar-brand" href="{{ auth()->check() ? route('dashboard') : route('home') }}">StudySpace</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu-principal" aria-controls="menu-principal" aria-expanded="false" aria-label="Abrir ou fechar o menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu-principal">
                <ul class="navbar-nav me-auto">
                    @auth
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
                    @endauth
                </ul>

                <div class="d-flex flex-wrap align-items-center gap-2 gap-lg-3 pt-2 pt-lg-0">
                    @auth
                        <span class="text-body-secondary text-break">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary btn-sm">Sair</button>
                        </form>
                    @else
                        <a class="btn btn-outline-secondary btn-sm" href="{{ route('login') }}">Entrar</a>
                        <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Criar conta</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>
