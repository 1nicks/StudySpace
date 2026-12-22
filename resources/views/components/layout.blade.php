@props(['title' => null, 'public' => false])

@php($hasSidebar = auth()->check() && ! $public)

<!DOCTYPE html>
<html lang="pt-BR" data-theme="light" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light dark">
        <title>{{ $title ? "{$title} | StudySpace" : 'StudySpace' }}</title>
        <x-favicon />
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
                <main id="conteudo" class="app-main" tabindex="-1">
                    @if (session('status'))
                        <p class="notice" role="status">{{ session('status') }}</p>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
