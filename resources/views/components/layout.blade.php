@props(['title' => null, 'public' => false])

@php($hasSidebar = auth()->check() && ! $public)

<!DOCTYPE html>
<html lang="pt-BR" data-theme="light" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light dark">
        <title>{{ $title ? "{$title} | StudySpace" : 'StudySpace' }}</title>
        <x-theme-script />
        @if ($hasSidebar)
            <x-sidebar-state-script />
        @endif
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <a class="skip-link btn btn-primary" href="#conteudo">Ir para o conteúdo</a>

        <div @class(['app-shell', 'app-shell-sidebar' => $hasSidebar])>
            @if ($hasSidebar)
                <x-sidebar />
            @else
                <x-site-header />
            @endif

            <div class="app-content">
                <main id="conteudo" class="container py-4 py-lg-5 flex-grow-1" tabindex="-1">
                    @if (session('status'))
                        <div class="panel p-3 mb-4" role="status">{{ session('status') }}</div>
                    @endif

                    {{ $slot }}
                </main>

                <footer class="container py-4 text-body-secondary small">
                    StudySpace, plataforma de organização acadêmica.
                </footer>
            </div>
        </div>
    </body>
</html>
