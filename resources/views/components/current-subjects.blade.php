@props(['subjects', 'lastTerm'])

{{-- Disciplinas em andamento, de qualquer período, com link para o bloco na grade. --}}
<section class="current" aria-labelledby="cursando">
    <div class="current-head">
        <h2 id="cursando">Cursando agora</h2>
        @if ($hours = $subjects->sum('workload_hours'))
            <span class="grade-hours">{{ $hours }} h</span>
        @endif
    </div>
    <ul class="current-list">
        @foreach ($subjects as $subject)
            <li @class(['grade-term', 'grade-term-open' => ! $subject->term]) style="--mix: {{ App\Support\TermScale::mix($subject->term, $lastTerm) }}%">
                <a class="grade-name" href="#disciplina-{{ $subject->id }}">{{ $subject->name }}</a>
                <span class="grade-meta">{{ $subject->term ? "{$subject->term}º período" : 'Sem período' }}</span>
            </li>
        @endforeach
    </ul>
</section>
