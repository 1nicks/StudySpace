@props(['symbol' => false])

{{-- A imagem vem do CSS, na versão do tema (resources/css/app.css). O nome fica em texto para leitores de tela. --}}
<span {{ $attributes->class(['logo', 'logo-symbol' => $symbol]) }}><span class="visually-hidden">StudySpace</span></span>
