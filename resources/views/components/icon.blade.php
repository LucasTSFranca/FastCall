@props(['name' => 'dot', 'size' => 20])

@php
    $paths = [
        'dot' => '<circle cx="12" cy="12" r="3" fill="currentColor" stroke="none"/>',
        'home' => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5.5 9.2V19a1.5 1.5 0 0 0 1.5 1.5h3.5V15h3v5.5H17a1.5 1.5 0 0 0 1.5-1.5V9.2"/>',
        'queue' => '<path d="M8.5 6.5h12M8.5 12h12M8.5 17.5h12"/><circle cx="4" cy="6.5" r="1.1" fill="currentColor" stroke="none"/><circle cx="4" cy="12" r="1.1" fill="currentColor" stroke="none"/><circle cx="4" cy="17.5" r="1.1" fill="currentColor" stroke="none"/>',
        'chart' => '<path d="M3.5 20.5h17"/><path d="M7 20.5v-6M12 20.5V7M17 20.5v-9"/>',
        'table' => '<path d="M3 9.5h18"/><path d="M6 9.5v9M18 9.5v9"/><path d="M9 9.5V7.2A3 3 0 0 1 15 7.2v2.3"/>',
        'building' => '<rect x="4.5" y="3.5" width="15" height="17" rx="2.5"/><path d="M9.5 7.5h1M13.5 7.5h1M9.5 11h1M13.5 11h1M9.5 14.5h1M13.5 14.5h1"/><path d="M10 20.5v-3h4v3"/>',
        'users' => '<path d="M15.5 20.5v-1.8a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v1.8"/><circle cx="8.7" cy="7.5" r="3.8"/><path d="M21.5 20.5v-1.8a4 4 0 0 0-3-3.85"/><path d="M16 3.9a3.8 3.8 0 0 1 0 7.2"/>',
        'user-plus' => '<path d="M14.5 20.5v-1.8a4 4 0 0 0-4-4H5.5a4 4 0 0 0-4 4v1.8"/><circle cx="8" cy="7.5" r="3.8"/><path d="M18.5 7.5v6M15.5 10.5h6"/>',
        'bell' => '<path d="M18 8.6a6 6 0 1 0-12 0c0 4.6-1.8 6.4-1.8 6.4h15.6S18 13.2 18 8.6Z"/><path d="M10.2 19a2 2 0 0 0 3.6 0"/>',
        'receipt' => '<path d="M6.5 3.5h11a1 1 0 0 1 1 1v16l-2.6-1.7-2.4 1.7-2.4-1.7-2.4 1.7-2.2-1.7V4.5a1 1 0 0 1 1-1Z"/><path d="M9.5 8h5M9.5 11.5h5"/>',
        'clock' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 1.8"/>',
        'check' => '<path d="m5 12.5 4.5 4.5L19 7"/>',
        'check-circle' => '<circle cx="12" cy="12" r="8.5"/><path d="m8.3 12.2 2.6 2.6 4.8-5"/>',
        'x' => '<path d="M6 6l12 12M18 6 6 18"/>',
        'x-circle' => '<circle cx="12" cy="12" r="8.5"/><path d="m9.2 9.2 5.6 5.6M14.8 9.2l-5.6 5.6"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'logout' => '<path d="M15 4.5h3a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2h-3"/><path d="m10 16.5 4.5-4.5L10 7.5"/><path d="M14.5 12H4"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'arrow-left' => '<path d="M19.5 12h-15"/><path d="m11 5.5-6.5 6.5L11 18.5"/>',
        'download' => '<path d="M12 3.5v11"/><path d="m7 10 5 5 5-5"/><path d="M4.5 19.5h15"/>',
        'printer' => '<path d="M7 8.5V3.5h10v5"/><rect x="3.5" y="8.5" width="17" height="8" rx="2"/><path d="M7 14.5v6h10v-6"/>',
        'qr' => '<rect x="4" y="4" width="6" height="6" rx="1.2"/><rect x="14" y="4" width="6" height="6" rx="1.2"/><rect x="4" y="14" width="6" height="6" rx="1.2"/><path d="M14 14h3v3h-3z"/><path d="M19.5 19.5h.5M19.5 14h.5M14 19.5h.5"/>',
        'trash' => '<path d="M4.5 7h15"/><path d="M9.5 7V5.2a1.2 1.2 0 0 1 1.2-1.2h2.6a1.2 1.2 0 0 1 1.2 1.2V7"/><path d="M6.5 7l.9 12.1a1.5 1.5 0 0 0 1.5 1.4h6.2a1.5 1.5 0 0 0 1.5-1.4L17.5 7"/><path d="M10.5 11v5.5M13.5 11v5.5"/>',
        'edit' => '<path d="M4 20h4.2L19 9.2a2.9 2.9 0 0 0-4.1-4.1L4 16v4Z"/><path d="m13.4 6.6 4 4"/>',
        'sparkles' => '<path d="M12 4.5 13.5 9 18 10.5 13.5 12 12 16.5 10.5 12 6 10.5 10.5 9 12 4.5Z"/><path d="M18.5 15.5l.7 1.8 1.8.7-1.8.7-.7 1.8-.7-1.8-1.8-.7 1.8-.7.7-1.8Z"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2.5v2M12 19.5v2M2.5 12h2M19.5 12h2M5.2 5.2l1.4 1.4M17.4 17.4l1.4 1.4M18.8 5.2l-1.4 1.4M6.6 17.4l-1.4 1.4"/>',
        'moon' => '<path d="M20 14.7A8.6 8.6 0 1 1 9.3 4a7 7 0 0 0 10.7 10.7Z"/>',
        'shield' => '<path d="M12 3.2 19 6v5.7c0 4.4-2.9 7.8-7 9.1-4.1-1.3-7-4.7-7-9.1V6l7-2.8Z"/>',
        'device' => '<rect x="7" y="2.5" width="10" height="19" rx="2.5"/><path d="M11 18.5h2"/>',
        'bolt' => '<path d="M13.2 2.5 4.5 14h6.2l-1 7.5 8.8-11.7h-6.2l.9-7.3Z"/>',
        'palette' => '<path d="M12 3.5a8.5 8.5 0 1 0 0 17c1.3 0 1.9-.9 1.9-1.8 0-1.2-1.1-1.7-1.1-2.8 0-1 .8-1.6 1.8-1.6h1.6a3.8 3.8 0 0 0 3.8-3.8c0-3.5-3.6-7-8-7Z"/><circle cx="8.2" cy="10.2" r="1.1" fill="currentColor" stroke="none"/><circle cx="12" cy="7.6" r="1.1" fill="currentColor" stroke="none"/><circle cx="15.8" cy="10.2" r="1.1" fill="currentColor" stroke="none"/>',
        'search' => '<circle cx="11" cy="11" r="6.8"/><path d="m20.5 20.5-4.2-4.2"/>',
        'alert' => '<path d="M12 4.2 3.4 19.5h17.2L12 4.2Z"/><path d="M12 10v4.2M12 17.2h.01"/>',
        'refresh' => '<path d="M20 12a8 8 0 1 1-2.3-5.7"/><path d="M20 4.5V9h-4.5"/>',
        'dot' => '<circle cx="12" cy="12" r="3" fill="currentColor" stroke="none"/>',
    ];
@endphp

<svg
    xmlns="http://www.w3.org/2000/svg"
    width="{{ $size }}"
    height="{{ $size }}"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="1.9"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
    {{ $attributes->merge(['class' => 'icon']) }}
>
    {!! $paths[$name] ?? $paths['dot'] !!}
</svg>
