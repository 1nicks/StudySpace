{{-- Cabeçalho das páginas públicas. Quem entrou navega pela sidebar. --}}
<header class="site-header">
    <a class="wordmark" href="{{ route('home') }}">StudySpace</a>

    <nav class="d-flex gap-2" aria-label="Acesso">
        @auth
            <a class="btn btn-outline-secondary" href="{{ route('dashboard') }}">Painel</a>
        @elseif (! request()->routeIs('login'))
            <a class="btn btn-outline-secondary" href="{{ route('login') }}">Entrar</a>
        @endauth
    </nav>
</header>
