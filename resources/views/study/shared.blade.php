<x-layout title="Compartilhados comigo">
    <x-page-header title="Compartilhados comigo" />

    @unless ($emailVerified)
        <x-empty-state title="Confirme o seu e-mail para ver o que compartilham com você">
            <p>Os convites são feitos para o seu e-mail, {{ auth()->user()->email }}. Confirme que ele é seu, e tudo o que já foi compartilhado com você aparece aqui.</p>
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary">Enviar link de confirmação</button>
            </form>
        </x-empty-state>
    @endunless

    @if ($invitations->isNotEmpty())
        <section class="study-area" aria-labelledby="convites">
            <div class="section-header">
                <h2 id="convites">{{ $invitations->count() === 1 ? '1 convite espera a sua resposta' : "{$invitations->count()} convites esperam a sua resposta" }}</h2>
            </div>
            <ul class="item-list">
                @foreach ($invitations as $share)
                    <li>
                        <x-icon :name="$share->item->type->icon()" />
                        <div class="item-body">
                            <p class="item-name">{{ $share->item->name }}</p>
                            <p class="muted">{{ $share->item->type->label() }} de {{ $share->item->subject->name }}</p>
                            <p class="muted">Convite de {{ $share->item->owner->name }} ({{ $share->item->owner->email }}), em {{ $share->invited_at->format('d/m/Y') }}</p>
                        </div>
                        <div class="row-actions">
                            <form method="POST" action="{{ route('study.invitations.accept', $share) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-primary">Aceitar<span class="visually-hidden"> {{ $share->item->name }}</span></button>
                            </form>
                            <form method="POST" action="{{ route('study.invitations.decline', $share) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-secondary">Recusar<span class="visually-hidden"> {{ $share->item->name }}</span></button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
            <p class="muted">O conteúdo só abre depois que você aceita.</p>
        </section>
    @endif

    @if ($shares->isNotEmpty())
        <section class="study-area" aria-labelledby="aceitos">
            <div class="section-header">
                <h2 id="aceitos">O que você pode ver</h2>
            </div>
            <ul class="item-list">
                @foreach ($shares as $share)
                    <li>
                        <x-icon :name="$share->item->type->icon()" />
                        <div class="item-body">
                            <a class="link" href="{{ route('study.items.show', $share->item) }}">{{ $share->item->name }}</a>
                            <p class="muted">{{ $share->item->type->label() }} de {{ $share->item->subject->name }}, por {{ $share->item->owner->name }}</p>
                        </div>
                        <div class="row-actions">
                            @if ($share->item->isDocument())
                                <a class="btn btn-row" href="{{ route('study.items.download', $share->item) }}">Baixar<span class="visually-hidden"> {{ $share->item->name }}</span></a>
                            @endif
                            <form method="POST" action="{{ route('study.shared.leave', $share) }}" data-confirm="Sair de “{{ $share->item->name }}”? Para voltar a ver, você precisa de um novo convite.">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-row">Sair<span class="visually-hidden"> de {{ $share->item->name }}</span></button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @elseif ($emailVerified && $invitations->isEmpty())
        <x-empty-state title="Ninguém compartilhou nada com você ainda">
            <p>Quando alguém convidar o seu e-mail, {{ auth()->user()->email }}, o convite aparece aqui para você aceitar ou recusar.</p>
        </x-empty-state>
    @endif
</x-layout>
