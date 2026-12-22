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
            <p class="notice">Este curso está inativo no StudySpace. Suas disciplinas continuam disponíveis para consulta.</p>
        @endunless

        @if ($subjects->isEmpty())
            <x-empty-state title="A grade ainda está vazia">
                <p>As disciplinas do seu curso ainda não foram cadastradas. Elas aparecem aqui assim que um administrador cadastrar a primeira.</p>
            </x-empty-state>
        @else
            <x-grade :periods="$subjectsByTerm" :label="'Grade de '.$course->name" linked />
            <p class="grade-key">Abra uma disciplina para ver os materiais dela. Quanto mais alto o bloco, maior a carga horária. A cor vai do azul ao roxo conforme o curso avança.</p>
        @endif
    @endif
</x-layout>
