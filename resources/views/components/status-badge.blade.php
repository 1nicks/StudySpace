@props(['active', 'feminine' => false])

<span @class(['status', 'status-active' => $active])>{{ $active ? ($feminine ? 'Ativa' : 'Ativo') : ($feminine ? 'Inativa' : 'Inativo') }}</span>
