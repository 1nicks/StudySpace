<x-layout title="Entrar">
    <div class="panel auth-panel p-4">
        <h1 class="h3 mb-4">Entrar</h1>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <x-forms.input name="email" label="E-mail" type="email" autocomplete="username" required autofocus />
            <x-forms.input name="password" label="Senha" type="password" autocomplete="current-password" required />

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" @checked(old('remember'))>
                <label class="form-check-label" for="remember">Continuar conectado</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">Entrar</button>
        </form>

        <p class="mt-4 mb-1"><a href="{{ route('password.request') }}">Esqueci a senha</a></p>
        <p class="mb-0">Ainda não tem conta? <a href="{{ route('register') }}">Criar conta</a></p>
    </div>
</x-layout>
