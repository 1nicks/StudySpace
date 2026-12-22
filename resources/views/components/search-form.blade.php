@props(['search', 'label'])

<form method="GET" class="row g-2 align-items-end mb-3" role="search">
    {{ $slot }}
    <div class="col-12 col-sm">
        <label class="form-label" for="busca">{{ $label }}</label>
        <input class="form-control" type="search" id="busca" name="busca" value="{{ $search }}">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-secondary">Buscar</button>
    </div>
</form>
