@extends('layouts.app')

@section('title', 'Logistics & Transport Company in Pune | Atyusha Logistics')
@section('meta_description', 'Pune logistics and transport company since 2015. FTL, PTL, industrial and commercial road freight services across Maharashtra and India. Request a quote.')

@push('structured_data')
    @php
        $organizationSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            '@id' => url('/').'#organization',
            'name' => 'ATYUSHA LOGISTICS LLP',
            'url' => url('/'),
            'logo' => asset('images/atyusha-logo.jpg'),
            'image' => asset('images/fleet/indian-highway-truck.jpg'),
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

@section('content')
    <div class="home-page">
        <div class="scroll-progress" aria-hidden="true" data-scroll-progress></div>

        <section class="hero" id="home" aria-labelledby="hero-title">
            <img
                class="hero__image"
                data-parallax="0.18"
                src="{{ asset('images/fleet/indian-highway-truck.jpg') }}"
                alt="Loaded Ashok Leyland cargo truck carrying road freight on an Indian highway."
                width="1400"
                height="1050"
                fetchpriority="high"
                decoding="async"
            >
            <div class="hero__shade" aria-hidden="true"></div>
            <div class="hero__glow" aria-hidden="true"></div>
            <span class="hero__beam" aria-hidden="true"></span>
            <div class="container hero__inner">
                <div class="hero__copy">
                    <p class="eyebrow">Logistics company in Pune</p>
                    <h1 id="hero-title">Industrial road freight from Pune, <span class="hero__accent">delivered with precision.</span></h1>
                    <p class="hero__description">ATYUSHA LOGISTICS LLP is a road transport company in Ranjangaon Ganpati, Pune, moving full truck load (FTL) and part truck load (PTL) freight for manufacturing, FMCG, industrial and corporate businesses across Maharashtra and India.</p>
                    <div class="hero__actions">
                        <a class="button button--accent" href="{{ route('contact') }}">Request a Freight Quote</a>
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
            <a class="hero__scroll" href="#operating-scale" aria-label="Scroll to operating scale">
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

        <section class="service-scope section" id="services" aria-labelledby="services-title">
            <div class="container">
                <div class="service-scope__heading" data-reveal>
                    <p class="eyebrow">Freight transportation services</p>
                    <h2 class="section-heading" id="services-title">Road transport services for <span class="heading-accent">every load size</span></h2>
                    <p class="section-intro">From full truck load and part truck load transport to primary, secondary and last-mile movement, we plan industrial and commercial goods transportation around your supply chain.</p>
                </div>

                <div class="service-scope__marquee" data-reveal>
                    <div class="service-scope__track" data-marquee-track>
                    <article class="service-card">
                        <span class="service-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M3 7h12v10H3zM15 10h4l3 3v4h-7z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" /><circle cx="7" cy="18" r="1.5" stroke="currentColor" stroke-width="1.6" /><circle cx="18" cy="18" r="1.5" stroke="currentColor" stroke-width="1.6" /></svg>
                        </span>
                        <p class="service-card__type">Dedicated truck</p>
                        <h3>Full truck load (FTL) transport</h3>
                        <p>A dedicated vehicle for bulk industrial and commercial consignments, moving point to point on a single schedule.</p>
                        <a class="service-card__link" href="{{ route('services') }}">Explore FTL <span aria-hidden="true">↗</span></a>
                    </article>

                    <article class="service-card">
                        <span class="service-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M4 5h16v14H4zM4 10h16M9 5v5m6-5v5M9 14h6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </span>
                        <p class="service-card__type">Shared capacity</p>
                        <h3>Part truck load (PTL) transport</h3>
                        <p>Shared truck space for smaller consignments, consolidated along compatible routes for efficient use of truck space.</p>
                        <a class="service-card__link" href="{{ route('services') }}">Explore PTL <span aria-hidden="true">↗</span></a>
                    </article>

                    <article class="service-card">
                        <span class="service-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M4 18h4a4 4 0 0 0 4-4v-4a4 4 0 0 1 4-4h4M16 3l4 3-4 3M4 7h3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </span>
                        <p class="service-card__type">Plant movement</p>
                        <h3>Primary transportation</h3>
                        <p>Industrial freight between plants, suppliers and warehouses, planned around production schedules and route requirements.</p>
                        <a class="service-card__link" href="{{ route('services') }}">Explore service <span aria-hidden="true">↗</span></a>
                    </article>

                    <article class="service-card">
                        <span class="service-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M4 6h16v12H4zM8 6v12m8-12v12M2 10h2m16 0h2M2 14h2m16 0h2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </span>
                        <p class="service-card__type">Distribution</p>
                        <h3>Secondary distribution</h3>
                        <p>Commercial goods transportation from warehouses and depots onward to distributors and dealers, coordinated with your team.</p>
                        <a class="service-card__link" href="{{ route('services') }}">Explore service <span aria-hidden="true">↗</span></a>
                    </article>

                    <article class="service-card">
                        <span class="service-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M19 10.1c0 5-7 10.2-7 10.2S5 15.1 5 10.1a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.6" /><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.6" /><path d="M17 18h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" /></svg>
                        </span>
                        <p class="service-card__type">Last mile</p>
                        <h3>Last-mile delivery</h3>
                        <p>Final-leg delivery with light commercial vehicles such as the Tata Ace, planned as part of the wider freight movement.</p>
                        <a class="service-card__link" href="{{ route('services') }}">Explore service <span aria-hidden="true">↗</span></a>
                    </article>

                    <article class="service-card">
                        <span class="service-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M5 8h12l-2.5-2.5M19 16H7l2.5 2.5M17 8l2 2-2 2M7 16l-2-2 2-2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </span>
                        <p class="service-card__type">Returns movement</p>
                        <h3>Reverse logistics</h3>
                        <p>Return movement of goods and packaging, coordinated alongside your outbound freight requirements.</p>
                        <a class="service-card__link" href="{{ route('services') }}">Explore service <span aria-hidden="true">↗</span></a>
                    </article>
                    </div>
                </div>

                <div class="service-scope__footnote" data-reveal>
                    <span class="service-scope__footnote-icon" aria-hidden="true">+</span>
                    <p><strong>One coordinated network.</strong> Road freight services across Maharashtra and goods transportation across India, planned from Pune.</p>
                    <a class="text-link" href="{{ route('services') }}">View all transport services <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </section>

        @php
            $fleetVehicles = [
                [
                    'name' => 'Tata Ace',
                    'detail' => 'Mini truck for local runs, small consignments and last-mile drops.',
                    'image' => 'tata-ace.jpg',
                    'alt' => 'Tata Ace mini truck loaded with pipes and goods for local last-mile delivery in India.',
                    'focus' => '32% 50%',
                ],
                [
                    'name' => 'Tata 407',
                    'detail' => 'Light truck for city distribution and regional part loads.',
                    'image' => 'tata-407-truck.jpg',
                    'alt' => 'Tata 407 light commercial goods truck with a tarpaulin-covered load in India.',
                    'focus' => '74% 50%',
                ],
                [
                    'name' => 'Tata 709 / 909',
                    'detail' => 'Medium-duty truck for regional industrial and commercial freight.',
                    'image' => 'tata-909-truck.jpg',
                    'alt' => 'Orange Tata 909 medium-duty goods truck with a high-sided cargo body in India.',
                    'focus' => '60% 50%',
                ],
                [
                    'name' => '22 FT Vehicles',
                    'detail' => 'Long-body trucks for full truck load and bulk industrial cargo.',
                    'image' => 'indian-container-truck.jpg',
                    'alt' => '22 ft long-body freight truck with tarpaulin-covered cargo on an Indian expressway.',
                    'focus' => '44% 50%',
                ],
                [
                    'name' => 'Container Trucks',
                    'detail' => 'Container truck transportation for high-volume, long-distance freight.',
                    'image' => 'container-truck-nh17.jpg',
                    'alt' => 'Container truck carrying a 20-foot shipping container on National Highway 17 between Goa and Mumbai.',
                    'focus' => '39% 50%',
                ],
            ];
        @endphp

        <section class="fleet-showcase section" id="fleet" aria-labelledby="fleet-title">
            <div class="container">
                <div class="fleet-showcase__heading fleet-showcase__intro" data-reveal>
                    <p class="eyebrow">Fleet &amp; infrastructure</p>
                    <h2 class="section-heading" id="fleet-title">Vehicles matched <span class="heading-accent">to the cargo</span></h2>
                    <p class="section-intro">From the Tata Ace for local drops to 22 FT vehicles and container trucks for long-haul loads, we place trucks sized to your consignment, route and timeline.</p>
                </div>

                <div class="fleet-orbit" data-fleet-orbit data-reveal>
                    <svg class="fleet-orbit__path" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                        <path d="M0 0 Q50 200 100 0" />
                    </svg>
                    <ul class="fleet-orbit__list">
                        @foreach ($fleetVehicles as $vehicle)
                            <li class="fleet-orbit__item" style="--fleet-index: {{ $loop->index }}; --fleet-focus: {{ $vehicle['focus'] }};">
                                <a class="fleet-orbit__link" href="{{ route('fleet') }}">
                                    <span class="fleet-orbit__frame">
                                        <img src="{{ asset('images/fleet/'.$vehicle['image']) }}" alt="{{ $vehicle['alt'] }}" loading="lazy" decoding="async">
                                    </span>
                                    <span class="fleet-orbit__name">{{ $vehicle['name'] }}</span>
                                    <span class="fleet-orbit__detail">{{ $vehicle['detail'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="fleet-showcase__note">
                    <p>Five vehicle categories for truck hire and transportation, from city deliveries to heavy freight across India.</p>
                    <a class="text-link" href="{{ route('fleet') }}">Explore our fleet and infrastructure <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </section>


        <section class="company-growth section" id="operations" aria-labelledby="growth-title">
            <div class="container company-growth__layout">
                <div class="company-growth__heading" data-reveal>
                    <p class="eyebrow">Why Atyusha</p>
                    <h2 class="section-heading" id="growth-title">A steady hand for <span class="heading-accent">every movement.</span></h2>
                    <p class="section-intro">Since 2015 we have coordinated road freight from Pune by planning vehicle placement, dispatch and delivery together, so every shipment has one accountable team behind it.</p>
                    <a class="text-link" href="{{ route('about') }}">About Atyusha Logistics <span aria-hidden="true">↗</span></a>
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
                <div class="company-growth__timeline" data-reveal>
                    <p class="eyebrow">Company growth</p>
                    <h3>Growth since 2015</h3>
                    <div class="company-growth__timeline-items">
                        <article class="timeline-card">
                            <span class="timeline-card__year">2015</span>
                            <p>ATYUSHA LOGISTICS LLP founded to coordinate road freight for industrial cargo.</p>
                        </article>
                        <article class="timeline-card">
                            <span class="timeline-card__year">Expansion</span>
                            <p>Expanded vehicle placements and customer base across primary and secondary transport routes.</p>
                        </article>
                        <article class="timeline-card">
                            <span class="timeline-card__year">Today</span>
                            <p>4000+ vehicle placements and 30+ customers supported by 24/7 operational support and MIS reporting.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>


        <section class="client-showcase section" id="clients" aria-labelledby="clients-title">
            <div class="container">
                <div class="client-showcase__heading" data-reveal>
                    <div>
                        <p class="eyebrow">Our trusted partners</p>
                        <h2 class="section-heading" id="clients-title">Trusted across <span class="heading-accent">industries.</span></h2>
                        <p class="section-intro">Manufacturing, FMCG, industrial and corporate businesses rely on us for industrial transportation and commercial goods movement.</p>
                    </div>
                    <a class="text-link" href="{{ route('clients') }}">Meet our clients <span aria-hidden="true">↗</span></a>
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

        <section class="quote" id="quote" aria-labelledby="quote-title">
            <div class="container quote__inner" data-reveal>
                <div>
                    <p class="eyebrow">Transport quote from Pune</p>
                    <h2 id="quote-title">Request a <span class="heading-accent">freight quote</span></h2>
                    <p class="quote__description">Tell us your pickup and delivery locations, cargo type and vehicle requirement. Our team will confirm truck availability and dispatch for FTL, PTL or container movement across Maharashtra and India.</p>
                </div>
                <a class="button button--light" href="{{ route('contact') }}">Request a Freight Quote</a>
            </div>
        </section>
    </div>
@endsection
