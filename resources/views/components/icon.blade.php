@props(['name', 'class' => 'size-5'])

<svg class="{{ $class }}" {{ $attributes->merge(['stroke-width' => '1.75']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('phone')
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z" />
            @break
        @case('mail')
            <rect x="3" y="5" width="18" height="14" rx="2" /><path d="m3.5 7 8.5 6 8.5-6" />
            @break
        @case('clock')
            <circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" />
            @break
        @case('pin')
            <path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21Z" /><circle cx="12" cy="9.5" r="2.5" />
            @break
        @case('arrow-right')
            <path d="M5 12h14M13 6l6 6-6 6" />
            @break
        @case('arrows-horizontal')
            <path d="m9 7-5 5 5 5M15 7l5 5-5 5" />
            @break
        @case('globe')
            <circle cx="12" cy="12" r="9" /><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3Z" />
            @break
        @case('arrow-left')
            <path d="M19 12H5M11 6l-6 6 6 6" />
            @break
        @case('photos')
            <rect x="3" y="5" width="14" height="14" rx="2" /><path d="M7 2h12a2 2 0 0 1 2 2v12" /><path d="m3 16 4-4 4 4 2-2 4 4" />
            @break
        @case('download')
            <path d="M12 4v11M7 10l5 5 5-5" /><path d="M5 20h14" />
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14" />
            @break
        @case('minus')
            <path d="M5 12h14" />
            @break
        @case('menu')
            <path d="M4 8h16M4 16h16" />
            @break
        @case('close')
            <path d="M6 6l12 12M18 6 6 18" />
            @break

        {{-- Calculator add-ons, named after their keys in pricing.extras. --}}
        @case('extra-lights')
            <path d="M3 5h18" /><path d="M8 5v2.5a4 4 0 0 0 8 0V5" /><path d="M12 15v1.5M7 14l-1 1.2M17 14l1 1.2M12 19.5v1" />
            @break
        @case('extra-chandelier')
            <path d="M12 2v6" /><path d="M4.5 9.5c0 2.8 3.4 4.5 7.5 4.5s7.5-1.7 7.5-4.5" /><path d="M8 11.5V9M16 11.5V9M12 14v3" />
            <path d="M4.5 9.5V7.8M19.5 9.5V7.8" /><path d="M10.5 17h3l-.6 3.2a.9.9 0 0 1-1.8 0Z" />
            <circle cx="4.5" cy="6.3" r="1.2" /><circle cx="19.5" cy="6.3" r="1.2" /><circle cx="8" cy="7.6" r="1" /><circle cx="16" cy="7.6" r="1" />
            @break
        @case('extra-pipes')
            <path d="M3 9h6M15 9h6" /><path d="M9.5 3v18M14.5 3v18" /><path d="M9.5 9h5" stroke-dasharray="1.5 1.5" />
            @break
        @case('extra-corners')
            <path d="M5 20V9l5-5h9" /><path d="M5 9h5V4" stroke-dasharray="1.5 1.5" />
            @break
        @case('extra-curtain')
            <path d="M3 4h18" /><path d="M6 4c1.6 5 1.6 11 0 16M10 4c-.8 6 0 12 1 16M18 4c-1.6 5-1.6 11 0 16M14 4c.8 6 0 12-1 16" />
            @break
    @endswitch
</svg>
