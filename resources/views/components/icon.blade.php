@props(['name'])

{{-- Ícones próprios, decorativos: o nome acessível vem sempre do texto ao lado. --}}
<svg {{ $attributes->class(['icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($name)
        @case('dashboard')
            <path d="M3 11l9-7 9 7v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z" />
            @break
        @case('courses')
            <path d="M12 4 2 9l10 5 10-5z" />
            <path d="M6 11.5V16c0 1.5 3 3 6 3s6-1.5 6-3v-4.5" />
            @break
        @case('subjects')
            <path d="M5 17V6a2 2 0 0 1 2-2h12v16H8a3 3 0 0 1 0-6h11" />
            @break
        @case('users')
            <circle cx="9" cy="8" r="3.5" />
            <path d="M3 20c0-3.5 2.5-6 6-6s6 2.5 6 6" />
            <path d="M16 4.8a3.5 3.5 0 0 1 0 6.4M18 14.5c1.9.9 3 2.9 3 5.5" />
            @break
        @case('logout')
            <path d="M10 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h5M15 8l4 4-4 4M19 12H9" />
            @break
        @case('in-progress')
            <circle cx="12" cy="12" r="8" />
            <path d="M12 4a8 8 0 0 1 0 16z" fill="currentColor" stroke="none" />
            @break
        @case('completed')
            <path d="M5 12.5l4.5 4.5L19 7.5" />
            @break
        @case('sidebar')
            <rect x="3" y="4" width="18" height="16" rx="2" />
            <path d="M9 4v16" />
            @break
        @case('link')
            <path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1" />
            <path d="M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1" />
            @break
        @case('file')
            <path d="M13 3H6a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9z" />
            <path d="M13 3v6h6" />
            @break
        @case('text')
            <path d="M4 6h16M4 10.5h16M4 15h16M4 19.5h9" />
            @break
        @case('up')
            <path d="M6 15l6-6 6 6" />
            @break
        @case('down')
            <path d="M6 9l6 6 6-6" />
            @break
        @case('folder')
            <path d="M3 6a1 1 0 0 1 1-1h5l2 2.5h9a1 1 0 0 1 1 1V18a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z" />
            @break
        @case('shared')
            <circle cx="6" cy="12" r="2.5" />
            <circle cx="17.5" cy="6" r="2.5" />
            <circle cx="17.5" cy="18" r="2.5" />
            <path d="M8.2 10.8l7-3.6M8.2 13.2l7 3.6" />
            @break
    @endswitch
</svg>
