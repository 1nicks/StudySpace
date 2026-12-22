@props(['route', 'active', 'icon'])

@php($isActive = request()->routeIs($active))

<li class="nav-item">
    <a @class(['nav-link', 'sidebar-item', 'active' => $isActive]) href="{{ route($route) }}" @if ($isActive) aria-current="page" @endif>
        <x-icon :name="$icon" />
        <span class="sidebar-label">{{ $slot }}</span>
    </a>
</li>
