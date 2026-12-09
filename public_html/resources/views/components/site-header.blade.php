@php
    $isHome = request()->routeIs('home');
    $sectionUrl = fn (string $section): string => ($isHome ? '' : route('home')).'#'.$section;
@endphp

<header class="site-header">
    <div class="container site-header__inner">
        <a class="brand" href="{{ $sectionUrl('home') }}" aria-label="ATYUSHA LOGISTICS LLP home">
            <x-brand-logo class="site-logo" />
        </a>

        <button class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="primary-navigation" data-nav-toggle>
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
            </svg>
        </button>

        <nav class="primary-navigation" id="primary-navigation" aria-label="Main navigation" data-primary-navigation data-scrollspy="page">
            <ul class="primary-navigation__links">
                <li><a href="{{ $sectionUrl('home') }}"@if ($isHome) aria-current="page"@endif>Home</a></li>
                <li><a href="{{ $sectionUrl('about') }}">About Us</a></li>
                <li><a href="{{ $sectionUrl('services') }}">Services</a></li>
                <li><a href="{{ $sectionUrl('fleet') }}">Fleet &amp; Infrastructure</a></li>
                <li><a href="{{ $sectionUrl('operations') }}">Operations</a></li>
                <li><a href="{{ $sectionUrl('clients') }}">Our Clients</a></li>
                <li><a href="{{ $sectionUrl('contact') }}">Contact</a></li>
            </ul>
        </nav>

        <a class="site-header__cta" href="{{ $sectionUrl('contact') }}">Get a Quote <span aria-hidden="true">↗</span></a>
    </div>
</header>
