@props(['tone' => 'dark'])

<span {{ $attributes->merge(['class' => 'brand-logo brand-logo--'.$tone]) }}>
    <svg class="brand-logo__mark" viewBox="0 0 64 56" aria-hidden="true" focusable="false">
        <defs>
            <linearGradient id="brand-logo-peak-{{ $tone }}" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#2560c4" />
                <stop offset="1" stop-color="#0d2f74" />
            </linearGradient>
        </defs>
        <path class="brand-logo__peak" fill="url(#brand-logo-peak-{{ $tone }})" d="M31.5 1.5 61 55 45.5 49.6 31.6 22.4 20.8 41.6 4.2 50.8Z" />
        <path class="brand-logo__road" d="M0.5 58C11 39 30 19.5 64 10.2L64 13.4C35 23.5 21 38 15.5 58Z" stroke-width="2.6" stroke-linejoin="round" paint-order="stroke" />
        <path class="brand-logo__lane" d="M8 58C17 40.5 32 23 64 11.8" fill="none" stroke-width="1.15" stroke-dasharray="3 2.4" />
    </svg>
    <span class="brand-logo__text">
        <span class="brand-logo__name">ATYUSHA</span>
        <span class="brand-logo__sub">Logistics LLP</span>
    </span>
</span>
