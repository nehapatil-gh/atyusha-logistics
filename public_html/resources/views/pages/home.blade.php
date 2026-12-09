@extends('layouts.app')

@section('title', 'Logistics & Transport Company in Pune | Atyusha Logistics')
@section('meta_description', 'Pune logistics and transport company since 2015. FTL, PTL, industrial and commercial road freight services across Maharashtra and India. Request a quote.')

@php
    $brandedHero = collect(['webp', 'jpg', 'jpeg', 'png'])
        ->map(fn (string $extension): string => 'images/atyusha-branded/hero-truck.'.$extension)
        ->first(fn (string $path): bool => is_file(public_path($path)));
    $heroImage = $brandedHero ?? 'images/photos/highway-freight.webp';
    $heroMobileImage = $brandedHero
        ? (is_file(public_path('images/atyusha-branded/hero-truck-960.webp')) ? 'images/atyusha-branded/hero-truck-960.webp' : null)
        : 'images/photos/highway-freight-960.webp';
    [$heroWidth, $heroHeight] = getimagesize(public_path($heroImage)) ?: [1920, 1280];
    $heroAlt = $brandedHero
        ? 'ATYUSHA LOGISTICS LLP branded freight truck on an Indian highway.'
        : 'Goods carrier truck on an Indian expressway at golden hour.';
@endphp

@push('structured_data')
    @php
        $organizationSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            '@id' => url('/').'#organization',
            'name' => 'ATYUSHA LOGISTICS LLP',
            'url' => url('/'),
            'logo' => asset('images/atyusha-logo.jpg'),
            'image' => asset($heroImage),
            'description' => 'Road freight and transportation company in Ranjangaon Ganpati, Pune, coordinating full truck load, part truck load, primary and secondary transportation and last-mile delivery for manufacturing, FMCG, industrial and corporate businesses.',
            'foundingDate' => '2015',
            'email' => 'AtyushaLogistics2@gmail.com',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Office No. 39, Mahaganapati Vyapar Sankul',
                'addressLocality' => 'Ranjangaon Ganpati, Pune',
                'addressRegion' => 'Maharashtra',
                'postalCode' => '412209',
                'addressCountry' => 'IN',
            ],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Pune'],
                ['@type' => 'State', 'name' => 'Maharashtra'],
                ['@type' => 'Country', 'name' => 'India'],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@push('head')
    <link rel="preload" as="image" href="{{ asset($heroImage) }}" fetchpriority="high">
@endpush

@section('content')
    <div class="home-page">
        <div class="scroll-progress" aria-hidden="true" data-scroll-progress></div>

        <section class="hero hero-cine" id="home" aria-labelledby="hero-title">
            <div class="hero-cine__media">
                <picture>
                    @if ($heroMobileImage)
                        <source media="(max-width: 767.98px)" srcset="{{ asset($heroMobileImage) }}">
                    @endif
                    <img
                        class="hero-cine__img"
                        data-parallax="0.12"
                        src="{{ asset($heroImage) }}"
                        alt="{{ $heroAlt }}"
                        width="{{ $heroWidth }}"
                        height="{{ $heroHeight }}"
                        fetchpriority="high"
                        decoding="async"
                    >
                </picture>
            </div>
            <div class="hero-cine__shade" aria-hidden="true"></div>
            <div class="hero-cine__glow" aria-hidden="true"></div>
            <div class="hero-cine__grain" aria-hidden="true"></div>
            <span class="hero__beam" aria-hidden="true"></span>
            <div class="container hero__inner">
                <div class="hero__copy">
                    <p class="eyebrow">Logistics company in Pune</p>
                    <h1 id="hero-title">Industrial road freight from Pune, <span class="hero__accent">delivered with precision.</span></h1>
                    <p class="hero__description">ATYUSHA LOGISTICS LLP is a road transport company in Ranjangaon Ganpati, Pune, moving full truck load (FTL) and part truck load (PTL) freight for manufacturing, FMCG, industrial and corporate businesses across Maharashtra and India.</p>
                    <div class="hero__actions">
                        <a class="button button--accent" href="#contact">Request a Freight Quote</a>
                        <a class="button button--outline-light" href="#services">
                            Explore Transport Services
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 4v11m-4-4 4 4 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </a>
                    </div>
                    <div class="hero__location">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19 10.1c0 5-7 10.2-7 10.2S5 15.1 5 10.1a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.6" /><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.6" /></svg>
                        Ranjangaon Ganpati, Pune, Maharashtra
                    </div>
                </div>
                <div class="hero__established" data-reveal>
                    <span class="hero__established-mark" aria-hidden="true">A</span>
                    <span><strong>Established 2015</strong><small>Road freight coordination</small></span>
                </div>
            </div>
            <a class="hero__scroll" href="#about" aria-label="Scroll to about us">
                <span>Discover Atyusha</span>
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 3v13m-5-5 5 5 5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" /></svg>
            </a>
        </section>

        <section class="operating-scale" id="operating-scale" aria-labelledby="scale-title">
            <div class="container">
                <div class="operating-scale__panel" data-reveal>
                    <div class="operating-scale__heading" data-reveal>
                        <p class="eyebrow">Verified operating scale</p>
                        <h2 class="section-heading" id="scale-title">Road freight capacity proven since 2015</h2>
                    </div>
                    <div class="operating-scale__cards">
                        <article class="scale-card" data-reveal>
                            <span class="scale-card__value" data-counter="4000" data-suffix="+">4000+</span>
                            <p>Vehicle placements completed</p>
                        </article>
                        <article class="scale-card" data-reveal>
                            <span class="scale-card__value" data-counter="30" data-suffix="+">30+</span>
                            <p>Business customers served</p>
                        </article>
                        <article class="scale-card" data-reveal>
                            <span class="scale-card__value" data-counter="3" data-prefix="₹" data-suffix=" Cr">₹3 Cr</span>
                            <p>Company turnover</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        @include('sections.about')

        @include('sections.services')

        @include('sections.fleet')

        <section class="operations-section" id="operations" aria-labelledby="growth-title">
            <div class="company-growth section">
            <div class="container company-growth__layout">
                <div class="company-growth__heading" data-reveal>
                    <p class="eyebrow">Why Atyusha</p>
                    <h2 class="section-heading" id="growth-title">A steady hand for <span class="heading-accent">every movement.</span></h2>
                    <p class="section-intro">Since 2015 we have coordinated road freight from Pune by planning vehicle placement, dispatch and delivery together, so every shipment has one accountable team behind it.</p>
                    <a class="text-link" href="#about">About Atyusha Logistics <span aria-hidden="true">↗</span></a>
                    <figure class="ops-media" data-reveal="media">
                        <div class="ops-media__frame">
                            <img
                                src="{{ asset('images/atyusha-branded/atyusha-box-truck-yard.webp') }}"
                                srcset="{{ asset('images/atyusha-branded/atyusha-box-truck-yard-960.webp') }} 960w, {{ asset('images/atyusha-branded/atyusha-box-truck-yard.webp') }} 1448w"
                                sizes="(max-width: 991px) 92vw, 440px"
                                alt="ATYUSHA LOGISTICS LLP branded closed-body truck parked at the yard, ready for dispatch."
                                width="1448"
                                height="1086"
                                loading="lazy"
                                decoding="async"
                                data-parallax="0.05"
                            >
                        </div>
                        <figcaption class="ops-media__badge">24/7 operational support</figcaption>
                    </figure>
                </div>
                <div class="company-growth__principles">
                    <article class="growth-card" data-reveal>
                        <span class="growth-card__number">01</span>
                        <span class="growth-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3.5v16.8M5.5 7.2h13M5.5 7.2 2.8 12h5.4L5.5 7.2Zm13 0-2.7 4.8h5.4l-2.7-4.8ZM5 20.5h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg></span>
                        <h3>Dispatch coordination</h3>
                        <p>Account coordination covers each load, from vehicle placement and loading time to route planning and delivery updates.</p>
                    </article>
                    <article class="growth-card" data-reveal>
                        <span class="growth-card__number">02</span>
                        <span class="growth-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m12 3.5 7 2.6v5.4c0 4.1-2.7 7.2-7 9-4.3-1.8-7-4.9-7-9V6.1l7-2.6Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" /><path d="m8.8 11.8 2.1 2.1 4.5-4.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg></span>
                        <h3>Road safety and vehicle readiness</h3>
                        <p>Driver placement and vehicle condition are checked before loading, following defined road safety standards.</p>
                    </article>
                    <article class="growth-card" data-reveal>
                        <span class="growth-card__number">03</span>
                        <span class="growth-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M6.5 3.5h7l4 4v13h-11v-17Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" /><path d="M13.5 3.5v4h4M9 12h6M9 15.5h6m-6 3.5h3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg></span>
                        <h3>Documentation and compliance</h3>
                        <p>E-way bill support, consignment paperwork and proof of delivery (POD and E-POD) managed in line with logistics regulations.</p>
                    </article>
                </div>
            </div>
            </div>

            @include('sections.workflow')
        </section>

        <div id="clients" class="clients-section">
        <section class="client-showcase section" aria-labelledby="clients-title">
            <div class="container">
                <div class="client-showcase__heading" data-reveal>
                    <div>
                        <p class="eyebrow">Our trusted partners</p>
                        <h2 class="section-heading" id="clients-title">Trusted across <span class="heading-accent">industries.</span></h2>
                        <p class="section-intro">Manufacturing, FMCG, industrial and corporate businesses rely on us for industrial transportation and commercial goods movement.</p>
                    </div>
                    <a class="text-link" href="#contact">Work with us <span aria-hidden="true">↗</span></a>
                </div>
            </div>
            <x-client-partner-marquee direction="right-to-left" variant="homepage" />
        </section>

        <section class="sector-trust" id="sector-trust" aria-labelledby="sector-title">
            <div class="container">
                <div class="sector-trust__panel" data-reveal>
                    <x-route-lines class="sector-trust__routes" />
                    <div class="sector-trust__inner">
                        <p class="eyebrow">Sector trust</p>
                        <h2 id="sector-title">Serving manufacturing, FMCG, industrial and corporate operations across India with <span class="sector-trust__emphasis">dependable freight coordination.</span></h2>
                        <ul class="sector-trust__sectors" aria-label="Sectors served">
                            <li>Manufacturing</li>
                            <li>FMCG</li>
                            <li>Industrial</li>
                            <li>Corporate</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        </div>

        @include('sections.contact', ['services' => \App\Http\Controllers\ContactController::SERVICES])
    </div>
@endsection
