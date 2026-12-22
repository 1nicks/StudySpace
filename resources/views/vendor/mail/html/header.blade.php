@props(['url'])

{{-- Troca só o cabeçalho dos e-mails do Laravel. Os leitores de e-mail não seguem o tema da página,
     por isso a imagem é PNG, na versão clara e com o fundo do próprio e-mail (#fafafa). --}}
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
<img src="{{ asset('logo-email.png') }}" width="138" alt="StudySpace">
</a>
</td>
</tr>
