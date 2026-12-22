@props(['title'])

<x-layout :title="$title" public>
    <div class="auth">
        <div class="auth-form">
            <h1>{{ $title }}</h1>
            {{ $slot }}
        </div>

        <div class="auth-grade" aria-hidden="true" inert>
            <x-grade :periods="App\Support\ExampleGrades::all()['Sistemas de Informação']" heading="h2" />
        </div>
    </div>
</x-layout>
