@props(['route', 'active', 'icon', 'count' => 0, 'countLabel' => ''])

@php($isActive = request()->routeIs($active))

<li class="nav-item">
    <a @class(['nav-link', 'sidebar-item', 'active' => $isActive]) href="{{ route($route) }}" @if ($isActive) aria-current="page" @endif>
        <x-icon :name="$icon" />
        <span class="sidebar-label">{{ $slot }}</span>
        @if ($count > 0)
            <span class="sidebar-count">{{ $count }}<span class="visually-hidden"> {{ $countLabel }}</span></span>
        @endif
    </a>
</li>
