@props(['item'])

@php($scope = $item->isFolder() ? "Remover a pasta “{$item->name}” e o que está nela?" : "Remover “{$item->name}”?")

<form method="POST" action="{{ route('study.items.remove', $item) }}" data-confirm="{{ $scope }} Quem tem acesso deixa de ver. Nada é apagado, e você pode restaurar em Removidos.">
    @csrf
    @method('PATCH')
    <button type="submit" class="btn btn-row">Remover<span class="visually-hidden"> {{ $item->name }}</span></button>
</form>
