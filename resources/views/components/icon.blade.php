@props(['name', 'size' => 20])
<svg {{ $attributes }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($name)
        @case('grid') <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/> @break
        @case('box') <path d="m12 3 9 5v9l-9 5-9-5V8z M3 8l9 5 9-5 M12 13v9 M7.5 5.5l9 5"/> @break
        @case('layers') <path d="m12 3 10 5-10 5L2 8z M3 12l9 4.5 9-4.5 M3 16l9 4.5 9-4.5"/> @break
        @case('report') <path d="M6 3h9l4 4v14H6z M14 3v5h5 M9 16v-3m3 3v-5m3 5v-3"/> @break
        @case('click') <path d="m6 4 13 9-6 1.2-2.5 6z M3 10H1m9-8V1m8 5 2-2"/> @break
        @case('trend') <path d="m3 17 6-6 4 3 8-9m-6 0h6v6"/> @break
        @case('external') <path d="M8 5H5v14h14v-4 M12 4h8v8 M20 4l-10 10"/> @break
        @case('arrow') <path d="M4 12h15m-6-6 6 6-6 6"/> @break
        @case('upRight') <path d="M6 18 18 6M6 6h12v12"/> @break
        @case('down') <path d="m6 9 6 6 6-6"/> @break
        @case('search') <circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/> @break
        @case('plus') <path d="M12 5v14M5 12h14"/> @break
        @case('edit') <path d="m5 14-1 6 6-1L21 8l-5-5z M13 6l5 5"/> @break
        @case('trash') <path d="M3 6h18M9 6V3h6v3M6 6l1 15h10l1-15M10 10v7m4-7v7"/> @break
        @case('clock') <circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3 2"/> @break
        @case('calendar') <rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v5m10-5v5M3 11h18"/> @break
        @case('download') <path d="M12 2v13m-5-5 5 5 5-5M4 16v5h16v-5"/> @break
        @case('logout') <path d="M9 4H4v16h5m5-12 5 4-5 4m-6-4h11"/> @break
        @case('user') <circle cx="12" cy="8" r="3.5"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/> @break
        @case('moon') <path d="M20 14A9 9 0 0 1 10 4a9 9 0 1 0 10 10z"/> @break
        @case('bag') <path d="M5 8h14l1 13H4z M9 9V6a3 3 0 0 1 6 0v3"/> @break
        @case('back') <path d="M20 12H5m6-6-6 6 6 6"/> @break
        @case('menu') <path d="M3 6h18M3 12h18M3 18h18"/> @break
        @case('check') <path d="m4 12 5 5L20 6"/> @break
        @case('link') <path d="m10 14 4-4m-6 3-1 1a3 3 0 0 0 4 5l3-3m2-3 1-1a3 3 0 0 0-4-5l-3 3"/> @break
    @endswitch
</svg>
