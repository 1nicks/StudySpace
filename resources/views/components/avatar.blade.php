@props(['user'])

{{-- Decorativo: o nome da pessoa aparece sempre em texto por perto. --}}
<span {{ $attributes->class(['avatar']) }} aria-hidden="true">
    @if ($user->photoUrl())
        <img src="{{ $user->photoUrl() }}" alt="">
    @else
        {{ $user->initials() }}
    @endif
</span>
