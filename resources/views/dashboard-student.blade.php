<x-layout title="Painel">
    @if (! $course)
        <x-empty-state title="Sua conta ainda não tem curso" heading="h1">
            <p>Peça a um administrador para vincular a sua conta ao seu curso. Depois disso, a grade aparece aqui.</p>
        </x-empty-state>
    @else
        @php
            $subjects = $subjectsByTerm->flatten(1);
            $terms = $subjectsByTerm->keys()->filter()->count();
            $hours = $subjects->sum('workload_hours');
            $completed = $subjects->filter(fn ($subject) => ($statuses[$subject->id] ?? null) === App\Enums\EnrollmentStatus::Completed);
            $current = $subjects->filter(fn ($subject) => ($statuses[$subject->id] ?? null) === App\Enums\EnrollmentStatus::InProgress);
        @endphp

        <div class="page-header">
            <div>
                <h1>{{ $course->name }}</h1>
                @if ($subjects->isNotEmpty())
                    <p class="muted mt-2 mb-0">
                        {{ $subjects->count() }} {{ $subjects->count() === 1 ? 'disciplina' : 'disciplinas' }}@if ($terms) em {{ $terms }} {{ $terms === 1 ? 'período' : 'períodos' }}@endif{{ $hours ? ", {$hours} horas no total" : '' }}
                    </p>
                @endif
            </div>
        </div>

        @unless ($course->is_active)
            <p class="notice">Este curso está inativo no StudySpace. Você ainda pode consultar a grade e marcar as suas disciplinas.</p>
        @endunless

        @if ($subjects->isEmpty())
            <x-empty-state title="A grade ainda está vazia">
                <p>As disciplinas do seu curso ainda não foram cadastradas. Elas aparecem aqui assim que um administrador cadastrar a primeira.</p>
            </x-empty-state>
        @else
            {{-- O id identifica o trecho que resources/js/progress.js troca a cada marcação. --}}
            <div id="progresso" class="progress-summary">
                <p class="progress-total">
                    Concluídas: {{ $completed->count() }} de {{ $subjects->count() }} {{ $subjects->count() === 1 ? 'disciplina' : 'disciplinas' }}{{ $hours ? ", {$completed->sum('workload_hours')} de {$hours} horas" : '' }}
                </p>
                @if ($current->isNotEmpty())
                    <x-current-subjects :subjects="$current" :last-term="max(1, $subjects->max('term') ?? 1)" />
                @endif
            </div>

            <p class="progress-help">
                Marque <x-icon name="in-progress" /> o que você está cursando e <x-icon name="completed" /> o que já concluiu, de qualquer período. O mesmo botão desfaz a marcação.
            </p>
            <p class="visually-hidden" role="status" data-progress-status></p>
            <p class="notice notice-error" role="alert" data-progress-error hidden>Não foi possível salvar a marcação. Recarregue a página e tente de novo.</p>

            <x-grade :periods="$subjectsByTerm" :label="'Grade de '.$course->name" :$statuses linked />
            <p class="grade-key">Abra uma disciplina para ver os materiais dela e guardar os seus. Quanto mais alto o bloco, maior a carga horária. A cor vai do azul ao roxo conforme o curso avança.</p>
        @endif
    @endif

    <x-study.elsewhere :subjects="$studySubjects" />
</x-layout>
