@props(['action', 'direction', 'name', 'enabled' => true])

@php($label = $direction === 'up' ? 'Subir' : 'Descer')

<form method="POST" action="{{ $action }}">
    @csrf
    @method('PATCH')
    <input type="hidden" name="direction" value="{{ $direction }}">
    {{-- Na ponta da lista não há para onde mover: o botão fica, desabilitado, para manter o alinhamento. --}}
    <button type="{{ $enabled ? 'submit' : 'button' }}" class="btn btn-row btn-icon" title="{{ $label }}" @disabled(! $enabled)>
        <x-icon :name="$direction" /><span class="visually-hidden">{{ $label }} {{ $name }}</span>
    </button>
</form>
