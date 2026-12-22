<x-layout :title="'Quem vê '.$item->name">
    <x-study.path :item="$item" :path="$item->ancestors()" is-owner>
        <li><a class="link" href="{{ route('study.items.show', $item) }}">{{ $item->name }}</a></li>
    </x-study.path>

    <x-page-header :title="'Quem vê “'.$item->name.'”'" />

    <form class="form-page" method="POST" action="{{ route('study.access.store', $item) }}">
        @csrf
        <x-forms.input name="email" label="E-mail de quem você quer convidar" type="email" maxlength="255" autocomplete="off" required
            hint="A pessoa precisa ter conta no StudySpace, com o e-mail confirmado. Se ela se cadastrar depois, convide de novo." />
        <p class="muted">
            Quem aceitar pode ver e baixar, mas não editar.
            @if ($item->isFolder())
                O convite vale para tudo o que está na pasta, inclusive o que você colocar depois.
            @endif
        </p>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Convidar</button>
        </div>
    </form>

    <section class="study-area" aria-labelledby="pessoas">
        <div class="section-header">
            <h2 id="pessoas">Pessoas convidadas</h2>
        </div>

        @if ($shares->isEmpty())
            <p class="muted">Você ainda não convidou ninguém para {{ $item->isFolder() ? 'esta pasta' : ($item->isNote() ? 'esta nota' : 'este documento') }}.</p>
        @else
            <ul class="item-list">
                @foreach ($shares as $share)
                    @php($accepted = $share->status === App\Enums\ShareStatus::Accepted)
                    <li>
                        <div class="item-body">
                            {{-- O nome só aparece depois do aceite, para o convite não revelar de quem é a conta. --}}
                            <p class="item-name">{{ $accepted ? $share->user->name : $share->email }}</p>
                            @if ($accepted)
                                <p class="muted">{{ $share->email }}</p>
                            @endif
                            <p><span @class(['status', 'status-active' => $accepted])>{{ $share->status->label() }}</span></p>
                        </div>
                        @if ($accepted || $share->status === App\Enums\ShareStatus::Pending)
                            <div class="row-actions">
                                <form method="POST" action="{{ route('study.access.revoke', [$item, $share]) }}" @if ($accepted) data-confirm="Retirar o acesso de {{ $share->user->name }}?" @endif>
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-row">{{ $accepted ? 'Retirar acesso' : 'Cancelar convite' }}<span class="visually-hidden"> de {{ $share->email }}</span></button>
                                </form>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    @if ($inherited->isNotEmpty())
        <section class="study-area" aria-labelledby="pelas-pastas">
            <div class="section-header">
                <h2 id="pelas-pastas">Também veem por causa da pasta</h2>
            </div>
            <ul class="item-list">
                @foreach ($inherited as $share)
                    <li>
                        <div class="item-body">
                            <p class="item-name">{{ $share->user->name }}</p>
                            <p class="muted">{{ $share->email }}</p>
                        </div>
                        <div class="row-actions">
                            <a class="btn btn-row" href="{{ route('study.access.index', $share->item) }}">Ver acesso à pasta {{ $share->item->name }}</a>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</x-layout>
