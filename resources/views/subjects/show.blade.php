@php
    use App\Enums\MaterialType;

    // A mesma cor que a disciplina tem na grade do painel.
    $mix = $subject->term && $lastTerm > 1 ? round(($subject->term - 1) / ($lastTerm - 1) * 100) : 0;
    $details = collect([
        $subject->code,
        $subject->term ? "{$subject->term}º período" : null,
        $subject->workload_hours ? "{$subject->workload_hours} horas" : null,
    ])->filter()->implode(', ');
@endphp

<x-layout :title="$subject->name">
    <p class="back-link"><a href="{{ route('dashboard') }}">Grade do curso</a></p>

    <div @class(['subject-header', 'grade-term', 'grade-term-open' => ! $subject->term]) style="--mix: {{ $mix }}%">
        <h1>{{ $subject->name }}</h1>
        @if ($details !== '')
            <p class="muted mb-0">{{ $details }}</p>
        @endif
    </div>

    <section>
        <h2 class="mb-3">Materiais</h2>

        @if ($materials->isEmpty())
            <x-empty-state title="Nenhum material ainda" heading="h3">
                <p>Quando um administrador publicar um link, um arquivo ou um texto desta disciplina, ele aparece aqui.</p>
            </x-empty-state>
        @else
            <ol class="material-list">
                @foreach ($materials as $material)
                    <li class="material">
                        <x-icon :name="$material->type->value" />
                        <div class="material-body">
                            <h3>{{ $material->title }}</h3>
                            @if ($material->description)
                                <p class="material-description">{{ $material->description }}</p>
                            @endif
                            @if ($material->type === MaterialType::Text)
                                @if (mb_strlen($material->content) > 600)
                                    <details>
                                        <summary>Ler o texto<span class="visually-hidden"> de {{ $material->title }}</span></summary>
                                        <div class="material-text">{{ $material->content }}</div>
                                    </details>
                                @else
                                    <div class="material-text">{{ $material->content }}</div>
                                @endif
                            @else
                                <p class="muted">{{ $material->summary() }}</p>
                            @endif
                        </div>
                        @if ($material->type === MaterialType::Link)
                            <a class="btn btn-outline-secondary" href="{{ $material->url }}" target="_blank" rel="noopener noreferrer">Abrir link<span class="visually-hidden"> {{ $material->title }}, em nova aba</span></a>
                        @elseif ($material->type === MaterialType::File)
                            <a class="btn btn-outline-secondary" href="{{ route('materials.download', $material) }}">Baixar<span class="visually-hidden"> {{ $material->title }}</span></a>
                        @endif
                    </li>
                @endforeach
            </ol>
        @endif
    </section>
</x-layout>
