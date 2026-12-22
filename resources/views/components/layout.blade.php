@props(['title' => null])

<!DOCTYPE html>
<html lang="pt-BR" data-theme="light" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light dark">
        <title>{{ $title ? "{$title} | StudySpace" : 'StudySpace' }}</title>
        <x-theme-script />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="d-flex flex-column min-vh-100">
        <a class="visually-hidden-focusable btn btn-primary m-2" href="#conteudo">Ir para o conteúdo</a>

        <x-site-header />

        <main id="conteudo" class="container py-4 py-lg-5 flex-grow-1" tabindex="-1">
            @if (session('status'))
                <div class="panel p-3 mb-4" role="status">{{ session('status') }}</div>
            @endif

            {{ $slot }}
        </main>

        <footer class="container py-4 text-body-secondary small">
            StudySpace, plataforma de organização acadêmica.
        </footer>
    </body>
</html>
