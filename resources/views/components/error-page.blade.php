@props(['title'])

{{-- Sem sessão nem usuário: a página precisa abrir mesmo quando a aplicação falha. --}}
<!DOCTYPE html>
<html lang="pt-BR" data-theme="light" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} | StudySpace</title>
        <x-theme-script />
        @vite(['resources/css/app.css'])
    </head>
    <body>
        <main class="container py-5">
            <div class="panel auth-panel p-4">
                <h1 class="h3">{{ $title }}</h1>
                <p>{{ $slot }}</p>
                <a class="btn btn-primary" href="{{ url('/') }}">Ir para o início</a>
            </div>
        </main>
    </body>
</html>
