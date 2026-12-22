@php($photoError = $errors->first('photo'))

<x-layout title="Minha conta">
    <x-page-header title="Minha conta" />

    <form class="form-page" method="POST" action="{{ route('account.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="photo-field">
            <x-avatar :user="$user" class="avatar-large" data-photo-preview />

            <div>
                <label class="form-label" for="photo">Foto</label>
                <input
                    @class(['form-control', 'is-invalid' => $photoError])
                    type="file"
                    id="photo"
                    name="photo"
                    accept="image/jpeg,image/png,image/webp"
                    aria-describedby="photo-dica photo-erro"
                    @if ($photoError) aria-invalid="true" @endif
                    data-photo-input
                >
                <div class="invalid-feedback" id="photo-erro" role="alert">{{ $photoError }}</div>
                <div class="form-text" id="photo-dica">JPG, PNG ou WebP de até 2 MB. Se a foto for maior, ela é reduzida aqui antes do envio.</div>

                @if ($user->photo_path)
                    <button type="submit" class="btn btn-row" form="remover-foto">Remover foto</button>
                @endif
            </div>
        </div>

        <x-forms.input name="name" label="Nome completo" :value="$user->name" maxlength="255" autocomplete="name" required />

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Salvar</button>
            <a class="btn btn-outline-secondary" href="{{ route('dashboard') }}">Cancelar</a>
        </div>
    </form>

    @if ($user->photo_path)
        <form id="remover-foto" method="POST" action="{{ route('account.photo.destroy') }}" data-confirm="Remover sua foto? As iniciais do seu nome aparecem no lugar dela.">
            @csrf
            @method('DELETE')
        </form>
    @endif
</x-layout>
