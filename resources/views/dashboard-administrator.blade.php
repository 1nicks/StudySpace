<x-layout title="Painel">
    <x-page-header title="Painel" />

    <div class="row g-3">
        @foreach ([
            ['Cursos ativos', $activeCourses, 'admin.courses.index', 'Gerenciar cursos'],
            ['Disciplinas ativas', $activeSubjects, 'admin.subjects.index', 'Gerenciar disciplinas'],
            ['Usuários ativos', $activeUsers, 'admin.users.index', 'Gerenciar usuários'],
        ] as [$label, $total, $route, $action])
            <div class="col-12 col-md-4">
                <section class="panel p-4 h-100">
                    <h2 class="h6 text-body-secondary">{{ $label }}</h2>
                    <p class="metric mb-3">{{ $total }}</p>
                    <a href="{{ route($route) }}">{{ $action }}</a>
                </section>
            </div>
        @endforeach
    </div>

    @if ($activeCourses === 0)
        <p class="mt-4 mb-0">
            O cadastro de estudantes só abre depois do primeiro curso.
            <a href="{{ route('admin.courses.create') }}">Cadastrar curso</a>
        </p>
    @endif
</x-layout>
