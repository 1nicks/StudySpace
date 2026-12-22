@props(['title', 'heading' => 'h2'])

<div class="empty">
    <div class="empty-grade" aria-hidden="true"><i></i><i></i><i></i></div>
    <div>
        <{{ $heading }}>{{ $title }}</{{ $heading }}>
        {{ $slot }}
    </div>
</div>
