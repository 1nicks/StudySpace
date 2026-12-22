@props(['action', 'active', 'name', 'confirm'])

<form method="POST" action="{{ $action }}" @if ($active) data-confirm="{{ $confirm }}" @endif>
    @csrf
    @method('PATCH')
    <input type="hidden" name="is_active" value="{{ $active ? 0 : 1 }}">
    <button type="submit" class="btn btn-outline-secondary btn-sm">
        {{ $active ? 'Inativar' : 'Ativar' }}<span class="visually-hidden"> {{ $name }}</span>
    </button>
</form>
