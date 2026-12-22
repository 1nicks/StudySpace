<x-auth-page title="Esqueci a senha">
    <p class="mb-4">Informe o e-mail da sua conta para receber um link e criar uma nova senha.</p>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <x-forms.input name="email" label="E-mail" type="email" autocomplete="username" required autofocus />
        <button type="submit" class="btn btn-primary w-100 mt-2">Enviar link</button>
    </form>

    <div class="auth-links">
        <p>Lembrou a senha? <a href="{{ route('login') }}">Entrar</a></p>
    </div>
</x-auth-page>
