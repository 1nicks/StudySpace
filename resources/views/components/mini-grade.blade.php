@props(['subjects'])

{{-- Miniatura decorativa: o texto ao lado dela sempre diz os mesmos números. --}}
@php
    $byTerm = $subjects->countBy(fn ($subject) => $subject->term ?? 0);
    $lastTerm = max(1, $byTerm->keys()->max() ?? 1);
@endphp

<div class="mini-grade" aria-hidden="true">
    @for ($term = 1; $term <= $lastTerm; $term++)
        <div class="mini-term" style="--mix: {{ $lastTerm > 1 ? round(($term - 1) / ($lastTerm - 1) * 100) : 0 }}%">
            @for ($i = 0; $i < min($byTerm[$term] ?? 0, 8); $i++)<i></i>@endfor
        </div>
    @endfor
    @if ($byTerm[0] ?? 0)
        <div class="mini-term mini-term-open">
            @for ($i = 0; $i < min($byTerm[0], 8); $i++)<i></i>@endfor
        </div>
    @endif
</div>
