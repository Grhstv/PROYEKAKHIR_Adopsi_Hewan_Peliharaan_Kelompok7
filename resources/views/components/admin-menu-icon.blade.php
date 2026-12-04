@props(['name'])

<svg {{ $attributes->merge(['class' => 'h-4 w-4 shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('dashboard')
            <rect x="3" y="3" width="7" height="9" rx="1" />
            <rect x="14" y="3" width="7" height="5" rx="1" />
            <rect x="14" y="12" width="7" height="9" rx="1" />
            <rect x="3" y="16" width="7" height="5" rx="1" />
            @break
        @case('adoptions')
            <path d="M8 3h8l4 4v14H4V3h4Z" />
            <path d="M14 3v5h5M8 13h8M8 17h5" />
            @break
        @case('disputes')
            <path d="m12 3 9 17H3l9-17Z" />
            <path d="M12 9v4m0 3h.01" />
            @break
        @case('animals')
            <ellipse cx="7" cy="8" rx="2" ry="3" />
            <ellipse cx="12" cy="5.5" rx="2" ry="3" />
            <ellipse cx="17" cy="8" rx="2" ry="3" />
            <path d="M12 11c-3.3 0-6 3.3-6 6.2A3 3 0 0 0 9.8 20c1.4-.5 3-.5 4.4 0a3 3 0 0 0 3.8-2.8c0-2.9-2.7-6.2-6-6.2Z" />
            @break
        @case('categories')
            <rect x="3" y="3" width="8" height="8" rx="1.5" />
            <rect x="13" y="3" width="8" height="8" rx="1.5" />
            <rect x="3" y="13" width="8" height="8" rx="1.5" />
            <rect x="13" y="13" width="8" height="8" rx="1.5" />
            @break
        @case('users')
            <circle cx="9" cy="8" r="3" />
            <path d="M3.5 20v-1.5a5.5 5.5 0 0 1 11 0V20h-11Z" />
            <path d="M16 5.5a3 3 0 0 1 0 5.8m2 3.2a5 5 0 0 1 2.5 4.3V20h-3" />
            @break
        @case('staff')
            <rect x="3" y="5" width="18" height="14" rx="2" />
            <circle cx="9" cy="11" r="2" />
            <path d="M6 16a3 3 0 0 1 6 0m3-5h3m-3 4h3" />
            @break
        @case('rescuers')
            <path d="M12 3 20 6v5c0 5-3.4 8.3-8 10-4.6-1.7-8-5-8-10V6l8-3Z" />
            <path d="m9 12 2 2 4-4" />
            @break
        @case('adopters')
            <path d="M20.8 8.7c0 4.1-8.8 10-8.8 10s-8.8-5.9-8.8-10A4.7 4.7 0 0 1 12 6.2a4.7 4.7 0 0 1 8.8 2.5Z" />
            @break
        @case('boarding')
            <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V10Z" />
            <path d="M9 21v-7h6v7" />
            @break
        @case('evaluations')
            <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z" />
            @break
        @case('announcements')
            <path d="M3 11v2a2 2 0 0 0 2 2h2l9 5V4l-9 5H5a2 2 0 0 0-2 2Z" />
            <path d="m7 15 2 6h4l-3-4m8-8a4 4 0 0 1 0 8" />
            @break
        @case('reports')
            <path d="M4 20V4m0 16h17" />
            <rect x="7" y="12" width="3" height="5" rx=".5" />
            <rect x="13" y="8" width="3" height="9" rx=".5" />
            <rect x="19" y="5" width="2" height="12" rx=".5" />
            @break
        @case('activity')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7v5l3 2" />
            @break
        @case('terms')
            <path d="M6 3h8l4 4v14H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" />
            <path d="M14 3v5h5M8 13h7m-7 4h4" />
            @break
        @case('settings')
            <circle cx="12" cy="12" r="3" />
            <path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.7 1l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.7-1l-1.7.7-1.4-2.4L7.3 15a8 8 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.7-1l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.7 1l1.7-.7 1.4 2.4-1.4 1.1a8 8 0 0 1-.1 2Z" />
            @break
    @endswitch
</svg>
