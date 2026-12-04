@props(['showName' => true])

<span {{ $attributes->class(['brand-lockup']) }}>
    <svg class="brand-mark" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <defs>
            <linearGradient id="fastcall-brand" x1="2" y1="2" x2="38" y2="38" gradientUnits="userSpaceOnUse">
                <stop stop-color="#7C6BFF" />
                <stop offset="0.55" stop-color="#A56BFF" />
                <stop offset="1" stop-color="#3BC9F5" />
            </linearGradient>
        </defs>
        <rect width="40" height="40" rx="12" fill="url(#fastcall-brand)" />
        <path d="M12.5 27.2a1 1 0 0 1-.8-1.6c1.5-1.8 2.3-4.2 2.3-6.9a6 6 0 0 1 12 0c0 2.7.8 5.1 2.3 6.9a1 1 0 0 1-.8 1.6h-15Z" fill="#fff" />
        <path d="M17.6 30.2a2.6 2.6 0 0 0 4.8 0" stroke="#fff" stroke-width="2" stroke-linecap="round" />
        <circle cx="28.4" cy="11.6" r="2.6" fill="#fff" />
    </svg>
    @if($showName)
        <span class="brand-wordmark">FastCall</span>
    @else
        <span class="visually-hidden">FastCall</span>
    @endif
</span>
