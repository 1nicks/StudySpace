@props(['periods', 'heading' => 'h2', 'label' => 'Grade curricular'])

{{--
    Grade curricular: uma coluna por período, um bloco por disciplina.
    $periods é uma lista no formato [período => disciplinas]. O período 0 reúne
    as disciplinas sem período definido.
--}}
@php($lastTerm = max(1, collect($periods)->keys()->max() ?? 1))

<div class="grade-scroll" role="region" aria-label="{{ $label }}" tabindex="0">
    <ol class="grade">
        @foreach ($periods as $term => $subjects)
            @php($hours = collect($subjects)->sum('workload_hours'))

            <li @class(['grade-term', 'grade-term-open' => $term === 0]) style="--mix: {{ $lastTerm > 1 && $term > 0 ? round(($term - 1) / ($lastTerm - 1) * 100) : 0 }}%; --index: {{ $loop->index }}">
                <div class="grade-head">
                    <{{ $heading }}>{{ $term === 0 ? 'Sem período' : "{$term}º período" }}</{{ $heading }}>
                    @if ($hours > 0)
                        <span class="grade-hours">{{ $hours }} h</span>
                    @endif
                </div>
                <ul class="grade-blocks">
                    @foreach ($subjects as $subject)
                        <li class="grade-block" style="--hours: {{ min($subject['workload_hours'] ?? 30, 200) }}">
                            <span class="grade-name">{{ $subject['name'] }}</span>
                            <span class="grade-meta">
                                <span>{{ $subject['code'] ?? '' }}</span>
                                <span>{{ isset($subject['workload_hours']) ? "{$subject['workload_hours']} h" : 'Sem carga horária' }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </li>
        @endforeach
    </ol>
</div>
