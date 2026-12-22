@props(['periods', 'heading' => 'h2', 'label' => 'Grade curricular', 'statuses' => null, 'linked' => false])

{{--
    Grade curricular: uma coluna por período, um bloco por disciplina.
    $periods é uma lista no formato [período => disciplinas]. O período 0 reúne
    as disciplinas sem período definido.
    Com $statuses, no formato [id da disciplina => situação], cada bloco mostra e
    altera a situação da disciplina para o estudante.
    Com linked, o nome abre a página da disciplina.
--}}
@php
    $tracked = $statuses !== null;
    $lastTerm = max(1, collect($periods)->keys()->max() ?? 1);
@endphp

<div class="grade-scroll" role="region" aria-label="{{ $label }}" tabindex="0">
    <ol class="grade">
        @foreach ($periods as $term => $subjects)
            @php($hours = collect($subjects)->sum('workload_hours'))

            <li @class(['grade-term', 'grade-term-open' => $term === 0]) style="--mix: {{ App\Support\TermScale::mix($term, $lastTerm) }}%; --index: {{ $loop->index }}">
                <div class="grade-head">
                    <{{ $heading }}>{{ $term === 0 ? 'Sem período' : "{$term}º período" }}</{{ $heading }}>
                    @if ($hours > 0)
                        <span class="grade-hours">{{ $hours }} h</span>
                    @endif
                </div>
                <ul class="grade-blocks">
                    @foreach ($subjects as $subject)
                        @php($status = $tracked ? ($statuses[$subject['id']] ?? App\Enums\EnrollmentStatus::NotTaken) : null)

                        <li @class(['grade-block', 'grade-block-tracked' => $tracked, "is-{$status?->value}" => $tracked]) @if ($tracked) id="disciplina-{{ $subject['id'] }}" @endif style="--hours: {{ min($subject['workload_hours'] ?? 30, 200) }}">
                            @if ($linked)
                                <a class="grade-name grade-link" href="{{ route('subjects.show', $subject) }}">{{ $subject['name'] }}</a>
                            @else
                                <span class="grade-name">{{ $subject['name'] }}</span>
                            @endif
                            <span class="grade-meta">
                                @isset ($subject['code'])
                                    <span>{{ $subject['code'] }}</span>
                                @endisset
                                <span>{{ isset($subject['workload_hours']) ? "{$subject['workload_hours']} h" : 'Sem carga horária' }}</span>
                                @if ($subject['materials_count'] ?? 0)
                                    <span class="grade-materials">{{ $subject['materials_count'] }} {{ $subject['materials_count'] === 1 ? 'material' : 'materiais' }}</span>
                                @endif
                            </span>
                            @if ($tracked)
                                <x-enrollment-form :$subject :$status />
                            @endif
                        </li>
                    @endforeach
                </ul>
            </li>
        @endforeach
    </ol>
</div>
