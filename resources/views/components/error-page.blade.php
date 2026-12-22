@props(['title'])

{{-- Sem sessão nem usuário: a página precisa abrir mesmo quando a aplicação falha. --}}
<!DOCTYPE html>
<html lang="pt-BR" data-theme="light" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light dark">
        <title>{{ $title }} | StudySpace</title>
        <x-favicon />
        <x-theme-script />
        @vite(['resources/css/app.css'])
    </head>
    <body>
        <main class="error-page">
            <x-logo />
            <x-empty-state :title="$title" heading="h1">
                <p>{{ $slot }}</p>
                <a class="btn btn-primary" href="{{ url('/') }}">Ir para o início</a>
            </x-empty-state>
        </main>
    </body>
</html>
