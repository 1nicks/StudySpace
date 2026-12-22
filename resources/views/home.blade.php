<x-layout public>
    <section class="py-lg-5">
        <h1 class="hero-title mb-3">Seu curso e suas disciplinas em um só lugar</h1>
        <p class="hero-text mb-4">
            O StudySpace ajuda estudantes universitários a organizar a vida acadêmica.
            Escolha o seu curso no cadastro e consulte as disciplinas dele, período por período.
        </p>
        <div class="d-flex flex-wrap gap-2">
            @auth
                <a class="btn btn-primary" href="{{ route('dashboard') }}">Ir para o painel</a>
            @else
                <a class="btn btn-primary" href="{{ route('register') }}">Criar conta</a>
                <a class="btn btn-outline-secondary" href="{{ route('login') }}">Entrar</a>
            @endauth
        </div>
    </section>
</x-layout>
