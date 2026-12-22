{{-- Cabeçalho das páginas públicas. Quem entrou navega pela sidebar. --}}
<header class="site-header">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2 py-2">
        <a class="navbar-brand" href="{{ route('home') }}">StudySpace</a>

        <nav class="d-flex gap-2" aria-label="Acesso">
            @auth
                <a class="btn btn-outline-secondary btn-sm" href="{{ route('dashboard') }}">Painel</a>
            @else
                <a class="btn btn-outline-secondary btn-sm" href="{{ route('login') }}">Entrar</a>
                <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Criar conta</a>
            @endauth
        </nav>
    </div>
</header>
