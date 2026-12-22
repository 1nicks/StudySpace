@props(['item', 'path', 'isOwner'])

{{-- Caminho até o item. Quem foi convidado só vê a partir da pasta compartilhada. --}}
<nav class="path" aria-label="Caminho">
    <ol>
        @if ($isOwner)
            <li><a class="link" href="{{ App\Support\StudyArea::url(auth()->user(), $item->subject) }}">{{ $item->subject->name }}</a></li>
        @else
            <li><a class="link" href="{{ route('study.shared') }}">Compartilhados comigo</a></li>
        @endif
        @foreach ($path as $folder)
            <li><a class="link" href="{{ route('study.items.show', $folder) }}">{{ $folder->name }}</a></li>
        @endforeach
        {{ $slot }}
    </ol>
</nav>
