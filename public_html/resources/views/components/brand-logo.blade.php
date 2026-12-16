@props(['tone' => 'dark'])

<span {{ $attributes->merge(['class' => 'brand-logo brand-logo--'.$tone]) }}>
    <img class="brand-logo__mark" src="{{ asset('images/icons/atyusha-mark.png') }}" alt="" width="200" height="183" decoding="async">
    <span class="brand-logo__text">
        <span class="brand-logo__name">ATYUSHA</span>
        <span class="brand-logo__sub">Logistics LLP</span>
    </span>
</span>
