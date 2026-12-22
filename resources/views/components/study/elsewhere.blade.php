@props(['subjects'])

@if ($subjects->isNotEmpty())
    <p class="mt-4 mb-0">
        Você também tem materiais guardados fora da sua grade atual:
        @foreach ($subjects as $subject)
            <a href="{{ route('study.index', $subject) }}">{{ $subject->name }}</a>{{ $loop->last ? '.' : ($loop->remaining === 1 ? ' e' : ',') }}
        @endforeach
    </p>
@endif
