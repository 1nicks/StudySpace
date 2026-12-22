<x-layout title="Criar nova senha">
    <div class="panel auth-panel p-4">
        <h1 class="h3 mb-4">Criar nova senha</h1>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <x-forms.input name="email" label="E-mail" type="email" :value="$email" autocomplete="username" required />
            <x-forms.input name="password" label="Nova senha" type="password" hint="Use pelo menos 8 caracteres, com letras e números." autocomplete="new-password" required autofocus />
            <x-forms.input name="password_confirmation" label="Repita a nova senha" type="password" autocomplete="new-password" required />
            <button type="submit" class="btn btn-primary w-100">Salvar nova senha</button>
        </form>
    </div>
</x-layout>
