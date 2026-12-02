@extends('layouts.app')

@section('title', 'ATYUSHA LOGISTICS LLP | Road Freight & Supply Chain')
@section('meta_description', 'Full truck load, part truck load, primary and secondary transportation, last-mile delivery and reverse logistics for manufacturing, FMCG, industrial and corporate clients across India.')

@section('content')
    <div class="home-page">
        <section class="hero" id="home" aria-labelledby="hero-title">
            <img
                class="hero__image"
                src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&amp;fit=crop&amp;w=2200&amp;q=85"
                srcset="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&amp;fit=crop&amp;w=960&amp;q=80 960w, https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&amp;fit=crop&amp;w=1600&amp;q=82 1600w, https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&amp;fit=crop&amp;w=2200&amp;q=85 2200w"
                sizes="100vw"
                alt=""
                fetchpriority="high"
            >
            <img
                class="hero__truck"
                src="{{ asset('images/atyusha-branded/atyusha-container-truck.webp') }}"
                alt="ATYUSHA LOGISTICS LLP branded container truck"
                fetchpriority="high"
            >
            <div class="hero__shade" aria-hidden="true"></div>
            <div class="container hero__inner">
                <div class="hero__copy">
                    <p class="eyebrow">B2B Road Freight</p>
                    <h1 id="hero-title">Industrial road freight, planned and dispatched with precision</h1>
                    <p class="hero__description">Full truck load, part truck load, primary and secondary transportation, last-mile delivery and reverse logistics for manufacturing, FMCG, industrial and corporate clients across India.</p>
                    <div class="hero__actions">
                        <a class="button button--accent" href="{{ route('contact') }}">Request a Quote</a>
                        <a class="button button--outline-light" href="#services">
                            Explore Services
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
                <div class="operating-scale__panel">
                    <div class="operating-scale__heading" data-reveal>
                        <p class="eyebrow">Operating scale</p>
                        <h2 class="section-heading" id="scale-title">Verified operating scale</h2>
                    </div>
                    <div class="operating-scale__cards">
                        <article class="scale-card" data-reveal>
                            <span class="scale-card__value" data-counter="4000" data-suffix="+">4000+</span>
                            <p>Vehicle placements</p>
                        </article>
                        <article class="scale-card" data-reveal>
                            <span class="scale-card__value" data-counter="30" data-suffix="+">30+</span>
                            <p>Customers served</p>
                        </article>
                        <article class="scale-card" data-reveal>
                            <span class="scale-card__value" data-counter="3" data-prefix="₹" data-suffix=" Cr">₹3 Cr</span>
                            <p>Turnover</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="service-scope section" id="services" aria-labelledby="services-title">
            <div class="container">
                <div class="service-scope__heading" data-reveal>
                    <p class="eyebrow">Service scope</p>
                    <h2 class="section-heading" id="services-title">Freight movement across every load size</h2>
                    <p class="section-intro">We coordinate transportation across full and part truck loads, primary and secondary movement, and last-mile delivery.</p>
                </div>

                <div class="service-scope__grid">
                    <article class="service-card" data-reveal>
                        <span class="service-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M3 7h12v10H3zM15 10h4l3 3v4h-7z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" /><circle cx="7" cy="18" r="1.5" stroke="currentColor" stroke-width="1.6" /><circle cx="18" cy="18" r="1.5" stroke="currentColor" stroke-width="1.6" /></svg>
                        </span>
                        <p class="service-card__type">Dedicated capacity</p>
                        <h3>Full truck load</h3>
                        <p>Dedicated vehicle capacity for bulk consignments moving point to point on a single schedule.</p>
                        <a class="service-card__link" href="{{ route('services') }}">Explore FTL <span aria-hidden="true">↗</span></a>
                    </article>

                    <article class="service-card" data-reveal>
                        <span class="service-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M4 5h16v14H4zM4 10h16M9 5v5m6-5v5M9 14h6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </span>
                        <p class="service-card__type">Shared capacity</p>
                        <h3>Part truck load</h3>
                        <p>Shared-capacity movement for smaller consignments, consolidated efficiently across routes.</p>
                        <a class="service-card__link" href="{{ route('services') }}">Explore PTL <span aria-hidden="true">↗</span></a>
                    </article>

                    <article class="service-card" data-reveal>
                        <span class="service-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M4 18h4a4 4 0 0 0 4-4v-4a4 4 0 0 1 4-4h4M16 3l4 3-4 3M4 7h3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </span>
                        <p class="service-card__type">Plant movement</p>
                        <h3>Primary transportation</h3>
                        <p>Inbound movement planned around the shipment, route and operational requirements.</p>
                        <a class="service-card__link" href="{{ route('services') }}">Explore service <span aria-hidden="true">↗</span></a>
                    </article>

                    <article class="service-card" data-reveal>
                        <span class="service-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M4 6h16v12H4zM8 6v12m8-12v12M2 10h2m16 0h2M2 14h2m16 0h2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </span>
                        <p class="service-card__type">Distribution</p>
                        <h3>Secondary distribution</h3>
                        <p>Onward distribution coordinated through customer and transport partner communication.</p>
                        <a class="service-card__link" href="{{ route('services') }}">Explore service <span aria-hidden="true">↗</span></a>
                    </article>

                    <article class="service-card" data-reveal>
                        <span class="service-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M19 10.1c0 5-7 10.2-7 10.2S5 15.1 5 10.1a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.6" /><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.6" /><path d="M17 18h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" /></svg>
                        </span>
                        <p class="service-card__type">Last mile</p>
                        <h3>Last-mile delivery</h3>
                        <p>Delivery support that brings the final leg of a shipment into the wider transport plan.</p>
                        <a class="service-card__link" href="{{ route('services') }}">Explore service <span aria-hidden="true">↗</span></a>
                    </article>

                    <article class="service-card" data-reveal>
                        <span class="service-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M5 8h12l-2.5-2.5M19 16H7l2.5 2.5M17 8l2 2-2 2M7 16l-2-2 2-2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </span>
                        <p class="service-card__type">Returns movement</p>
                        <h3>Reverse logistics</h3>
                        <p>Return movement coordinated as part of your broader logistics requirements.</p>
                        <a class="service-card__link" href="{{ route('services') }}">Explore service <span aria-hidden="true">↗</span></a>
                    </article>
                </div>

                <div class="service-scope__footnote" data-reveal>
                    <span class="service-scope__footnote-icon" aria-hidden="true">+</span>
                    <p><strong>One coordinated network.</strong> Primary and secondary transport planned around your supply chain.</p>
                    <a class="text-link" href="{{ route('services') }}">View all services <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </section>

        <section class="fleet-showcase section" id="fleet" aria-labelledby="fleet-title">
            <div class="container">
                <div class="fleet-showcase__heading fleet-showcase__intro" data-reveal>
                    <div>
                        <p class="eyebrow">Fleet &amp; capacity</p>
                        <h2 class="section-heading" id="fleet-title">Vehicles matched to the cargo</h2>
                    </div>
                    <p class="section-intro">From regional distribution to high-volume freight, explore the vehicle categories available for your requirements.</p>
                </div>

                <div class="fleet-showcase__grid">
                    <a class="fleet-card" href="{{ route('fleet') }}" data-reveal>
                        <span class="fleet-card__image"><img src="{{ asset('images/atyusha-branded/fleet/tata-ace.svg') }}" alt="" loading="lazy"></span>
                        <span class="fleet-card__copy"><strong>Tata Ace</strong><small>Light commercial vehicle</small></span>
                        <span class="fleet-card__arrow" aria-hidden="true">↗</span>
                    </a>
                    <a class="fleet-card" href="{{ route('fleet') }}" data-reveal>
                        <span class="fleet-card__image"><img src="{{ asset('images/atyusha-branded/fleet/tata-407.svg') }}" alt="" loading="lazy"></span>
                        <span class="fleet-card__copy"><strong>Tata 407</strong><small>Medium commercial vehicle</small></span>
                        <span class="fleet-card__arrow" aria-hidden="true">↗</span>
                    </a>
                    <a class="fleet-card" href="{{ route('fleet') }}" data-reveal>
                        <span class="fleet-card__image"><img src="{{ asset('images/atyusha-branded/fleet/tata-709-909.svg') }}" alt="" loading="lazy"></span>
                        <span class="fleet-card__copy"><strong>Tata 709 / 909</strong><small>Regional freight movement</small></span>
                        <span class="fleet-card__arrow" aria-hidden="true">↗</span>
                    </a>
                    <a class="fleet-card" href="{{ route('fleet') }}" data-reveal>
                        <span class="fleet-card__image"><img src="{{ asset('images/atyusha-branded/fleet/22-ft-vehicles.svg') }}" alt="" loading="lazy"></span>
                        <span class="fleet-card__copy"><strong>22 FT vehicles</strong><small>Full-body capacity</small></span>
                        <span class="fleet-card__arrow" aria-hidden="true">↗</span>
                    </a>
                    <a class="fleet-card fleet-card--wide" href="{{ route('fleet') }}" data-reveal>
                        <span class="fleet-card__image"><img src="{{ asset('images/atyusha-branded/fleet/container-trucks.svg') }}" alt="" loading="lazy"></span>
                        <span class="fleet-card__copy"><strong>Container trucks</strong><small>Container and heavy haulage</small></span>
                        <span class="fleet-card__arrow" aria-hidden="true">↗</span>
                    </a>
                </div>
                <div class="fleet-showcase__note">
                    <p>Tata Ace, Tata 407 and Tata 709/909, 22 FT vehicles and container trucks support different transport requirements.</p>
                    <a class="text-link" href="{{ route('fleet') }}">Explore the fleet <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </section>

        <section class="company-growth section" id="operations" aria-labelledby="growth-title">
            <div class="container company-growth__layout">
                <div class="company-growth__heading" data-reveal>
                    <p class="eyebrow">Why Atyusha</p>
                    <h2 class="section-heading" id="growth-title">A steady hand for every movement.</h2>
                    <p class="section-intro">ATYUSHA LOGISTICS LLP coordinates industrial and commercial road freight for manufacturing, FMCG, industrial, and corporate clients across India.</p>
                    <a class="text-link" href="{{ route('about') }}">About Atyusha Logistics <span aria-hidden="true">↗</span></a>
                </div>
                <div class="company-growth__principles">
                    <article class="growth-card" data-reveal>
                        <span class="growth-card__number">01</span>
                        <span class="growth-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M12 3.5v16.8M5.5 7.2h13M5.5 7.2 2.8 12h5.4L5.5 7.2Zm13 0-2.7 4.8h5.4l-2.7-4.8ZM5 20.5h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg></span>
                        <h3>Corporate governance</h3>
                        <p>Clear account coordination, documented dispatch processes, and accountable management for every corporate freight engagement.</p>
                    </article>
                    <article class="growth-card" data-reveal>
                        <span class="growth-card__number">02</span>
                        <span class="growth-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m12 3.5 7 2.6v5.4c0 4.1-2.7 7.2-7 9-4.3-1.8-7-4.9-7-9V6.1l7-2.6Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" /><path d="m8.8 11.8 2.1 2.1 4.5-4.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg></span>
                        <h3>Road safety discipline</h3>
                        <p>Driver placement and vehicle readiness are managed against defined safety standards before any cargo is dispatched.</p>
                    </article>
                    <article class="growth-card" data-reveal>
                        <span class="growth-card__number">03</span>
                        <span class="growth-card__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M6.5 3.5h7l4 4v13h-11v-17Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" /><path d="M13.5 3.5v4h4M9 12h6M9 15.5h6m-6 3.5h3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" /></svg></span>
                        <h3>Statutory compliance</h3>
                        <p>E-way billing support and commercial documentation are handled in line with logistics regulations, with POD and E-POD captured at delivery.</p>
                    </article>
                </div>
                <div class="company-growth__timeline" data-reveal>
                    <p class="eyebrow">Company growth</p>
                    <h3>Growth since 2015</h3>
                    <div class="company-growth__timeline-items">
                        <article class="timeline-card">
                            <span class="timeline-card__year">2015</span>
                            <p>ATYUSHA LOGISTICS LLP founded to provide road freight coordination.</p>
                        </article>
                        <article class="timeline-card">
                            <span class="timeline-card__year">Expansion</span>
                            <p>Expanded vehicle placements and customer base across primary and secondary routes.</p>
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
                        <p class="eyebrow">Customer partners</p>
                        <h2 class="section-heading" id="clients-title">Trusted across industries.</h2>
                    </div>
                    <a class="text-link" href="{{ route('clients') }}">Meet our clients <span aria-hidden="true">↗</span></a>
                </div>
                <div class="client-showcase__logos" aria-label="Customer names listed in the company profile">
                    <span data-reveal>Britannia Industries Ltd.</span>
                    <span data-reveal>ITC Ltd.</span>
                    <span data-reveal>Whirlpool of India</span>
                    <span data-reveal>LG Electronics</span>
                    <span data-reveal>Minds Corp. Ltd.</span>
                    <span data-reveal>Atharva Metal Pvt. Ltd.</span>
                </div>
                <p class="client-showcase__note">Client names are listed as supplied in the company profile.</p>
            </div>
        </section>

        <section class="sector-trust section" id="sector-trust" aria-labelledby="sector-title">
            <div class="container sector-trust__inner" data-reveal>
                <p class="eyebrow">Sector trust</p>
                <h2 class="visually-hidden" id="sector-title">Sector trust</h2>
                <blockquote>Serving manufacturing, FMCG, industrial and corporate operations across India with dependable freight coordination.</blockquote>
                <p class="sector-trust__attribution">— Manufacturing, FMCG, industrial and corporate clients</p>
            </div>
        </section>

        <section class="quote" id="quote" aria-labelledby="quote-title">
            <div class="container quote__inner" data-reveal>
                <div>
                    <p class="eyebrow">Let's move your business forward</p>
                    <h2 id="quote-title">Request a freight quote</h2>
                    <p class="quote__description">Share your pickup and delivery locations, cargo details and transport requirements. We will confirm fleet availability and dispatch.</p>
                </div>
                <a class="button button--light" href="{{ route('contact') }}">Request a Quote</a>
            </div>
        </section>
    </div>
@endsection
