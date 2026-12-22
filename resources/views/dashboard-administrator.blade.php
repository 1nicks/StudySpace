<x-layout title="Painel">
    <h1 class="visually-hidden">Painel</h1>

    @if ($activeCourses === 0)
        <x-empty-state title="Comece pelo primeiro curso">
            <p>O cadastro de estudantes só abre depois que existir um curso ativo. As disciplinas também dependem dele.</p>
            <a class="btn btn-primary" href="{{ route('admin.courses.create') }}">Cadastrar curso</a>
        </x-empty-state>
    @else
        <p class="overview">
            O StudySpace tem
            <a href="{{ route('admin.courses.index') }}">{{ $activeCourses }} {{ $activeCourses === 1 ? 'curso' : 'cursos' }}</a>,
            <a href="{{ route('admin.subjects.index') }}">{{ $activeSubjects }} {{ $activeSubjects === 1 ? 'disciplina' : 'disciplinas' }}</a> e
            <a href="{{ route('admin.users.index') }}">{{ $activeUsers }} {{ $activeUsers === 1 ? 'usuário' : 'usuários' }}</a>
            {{ $activeCourses + $activeSubjects + $activeUsers === 1 ? 'ativo' : 'ativos' }}.
        </p>

        <section>
            <div class="section-header">
                <h2>Grade de cada curso</h2>
                <a class="btn btn-outline-secondary" href="{{ route('admin.subjects.create') }}">Cadastrar disciplina</a>
            </div>

            <ul class="course-list">
                @foreach ($courses as $course)
                    @php($terms = $course->subjects->pluck('term')->filter()->unique()->count())
                    <li>
                        <div>
                            <a class="link" href="{{ route('admin.subjects.index', ['curso' => $course->id]) }}">{{ $course->name }}</a>
                            <p class="muted">
                                @if ($course->subjects->isEmpty())
                                    Nenhuma disciplina ativa
                                @else
                                    {{ $course->subjects->count() }} {{ $course->subjects->count() === 1 ? 'disciplina' : 'disciplinas' }}@if ($terms) em {{ $terms }} {{ $terms === 1 ? 'período' : 'períodos' }}@endif
                                @endif
                            </p>
                        </div>
                        <x-mini-grade :subjects="$course->subjects" />
                    </li>
                @endforeach
            </ul>

            @if ($activeCourses > $courses->count())
                <p><a href="{{ route('admin.courses.index') }}">Ver todos os cursos</a></p>
            @endif
        </section>
    @endif

    <x-study.elsewhere :subjects="$studySubjects" />
</x-layout>
