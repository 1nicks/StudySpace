@props(['route', 'active'])

@php($isActive = request()->routeIs($active))

<li class="nav-item">
    <a class="nav-link @if ($isActive) active @endif" href="{{ route($route) }}" @if ($isActive) aria-current="page" @endif>{{ $slot }}</a>
</li>
