@props(['search', 'label'])

<form method="GET" class="list-search" role="search">
    {{ $slot }}
    <div>
        <label class="form-label" for="busca">{{ $label }}</label>
        <input class="form-control" type="search" id="busca" name="busca" value="{{ $search }}">
    </div>
    <button type="submit" class="btn btn-outline-secondary">Buscar</button>
</form>
