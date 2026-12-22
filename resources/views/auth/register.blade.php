<x-layout title="Criar conta">
    <div class="panel auth-panel p-4">
        <h1 class="h3 mb-4">Criar conta</h1>

        @if ($courses->isEmpty())
            <p>O cadastro ainda não está aberto, porque nenhum curso foi cadastrado. Tente de novo mais tarde.</p>
        @else
            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <x-forms.input name="name" label="Nome completo" autocomplete="name" maxlength="255" required autofocus />
                <x-forms.input name="email" label="E-mail" type="email" autocomplete="username" maxlength="255" required />
                <x-forms.select name="course_id" label="Curso" :options="$courses->pluck('name', 'id')" placeholder="Selecione o seu curso" required />
                <x-forms.input name="password" label="Senha" type="password" hint="Use pelo menos 8 caracteres, com letras e números." autocomplete="new-password" required />
                <x-forms.input name="password_confirmation" label="Repita a senha" type="password" autocomplete="new-password" required />
                <button type="submit" class="btn btn-primary w-100">Criar conta</button>
            </form>
        @endif

        <p class="mt-4 mb-0">Já tem conta? <a href="{{ route('login') }}">Entrar</a></p>
    </div>
</x-layout>
