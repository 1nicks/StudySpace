@php($examples = App\Support\ExampleGrades::all())

<x-layout public>
    <div class="home">
        <div class="home-intro">
            <h1>Sua grade inteira, período por período</h1>

            <div class="home-text">
                <p>Crie a conta, escolha o seu curso e consulte as disciplinas, os códigos e a carga horária de cada período.</p>
                @auth
                    <a class="btn btn-primary btn-lg" href="{{ route('dashboard') }}">Ir para o painel</a>
                @else
                    <a class="btn btn-primary btn-lg" href="{{ route('register') }}">Criar conta</a>
                @endauth
            </div>
        </div>

        <section aria-labelledby="exemplos">
            <div class="example-bar">
                <p id="exemplos">Exemplos de grade, com os seis primeiros períodos:</p>
                <div class="example-tabs" role="tablist" aria-labelledby="exemplos">
                    @foreach ($examples as $course => $periods)
                        <button type="button" role="tab" @class(['active' => $loop->first]) id="exemplo-aba-{{ $loop->index }}" data-bs-toggle="tab" data-bs-target="#exemplo-{{ $loop->index }}" aria-controls="exemplo-{{ $loop->index }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" @unless ($loop->first) tabindex="-1" @endunless>{{ $course }}</button>
                    @endforeach
                </div>
            </div>

            <div class="tab-content">
                @foreach ($examples as $course => $periods)
                    <div @class(['tab-pane', 'active' => $loop->first]) id="exemplo-{{ $loop->index }}" role="tabpanel" aria-labelledby="exemplo-aba-{{ $loop->index }}">
                        <x-grade :periods="$periods" :label="'Exemplo de grade de '.$course" />
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-layout>
