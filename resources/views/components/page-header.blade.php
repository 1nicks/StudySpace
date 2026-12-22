@props(['title'])

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <h1 class="h3 mb-0">{{ $title }}</h1>
    {{ $slot }}
</div>
