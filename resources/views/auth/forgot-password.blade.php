<x-layout title="Esqueci a senha">
    <div class="panel auth-panel p-4">
        <h1 class="h3 mb-3">Esqueci a senha</h1>
        <p class="text-body-secondary">Informe o e-mail da sua conta para receber um link e criar uma nova senha.</p>

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <x-forms.input name="email" label="E-mail" type="email" autocomplete="username" required autofocus />
            <button type="submit" class="btn btn-primary w-100">Enviar link</button>
        </form>

        <p class="mt-4 mb-0"><a href="{{ route('login') }}">Voltar para a entrada</a></p>
    </div>
</x-layout>
