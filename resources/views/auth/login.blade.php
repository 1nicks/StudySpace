<x-auth-page title="Entrar">
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <x-forms.input name="email" label="E-mail" type="email" autocomplete="username" required autofocus />
        <x-forms.input name="password" label="Senha" type="password" autocomplete="current-password" required />

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" @checked(old('remember'))>
            <label class="form-check-label" for="remember">Continuar conectado</label>
        </div>

        <button type="submit" class="btn btn-primary w-100">Entrar</button>
    </form>

    <div class="auth-links">
        <p><a href="{{ route('password.request') }}">Esqueci a senha</a></p>
        <p>Ainda não tem conta? <a href="{{ route('register') }}">Criar conta</a></p>
    </div>
</x-auth-page>
