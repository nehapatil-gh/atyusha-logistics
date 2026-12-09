@extends('layouts.app')

@section('title', 'About Us | Road Freight Company in Pune | ATYUSHA LOGISTICS LLP')
@section('meta_description', 'Since 2015, ATYUSHA LOGISTICS LLP has coordinated industrial and commercial road freight from Pune for manufacturing, FMCG and corporate clients across India.')

@section('content')
    <section class="about-hero" aria-labelledby="about-hero-title">
        <x-route-lines class="about-hero__routes" />
        <div class="container about-hero__inner">
            <p class="eyebrow about-hero__eyebrow">ABOUT ATYUSHA LOGISTICS</p>
            <h1 id="about-hero-title">Structured road freight. <span class="hero__accent">Built on trust since 2015.</span></h1>
            <p class="about-hero__description">ATYUSHA LOGISTICS LLP is a logistics company in Pune coordinating industrial and commercial road freight, from vehicle placement and dispatch planning to delivery, for manufacturing, FMCG and corporate clients across India.</p>
            <ul class="about-hero__facts" aria-label="Company facts">
                <li>Ranjangaon Ganpati, Pune</li>
                <li>Established 2015</li>
                <li>FTL and PTL road freight</li>
            </ul>
        </div>
    </section>

    <section class="about-history section" aria-labelledby="about-history-title">
        <div class="container about-history__layout">
            <figure class="about-history__media" data-reveal>
                <span class="about-history__frame" aria-hidden="true"></span>
                <div class="about-history__image-wrap">
                    <img
                        class="about-history__image"
                        src="{{ asset('images/fleet/indian-container-truck.jpg') }}"
                        alt="Loaded Ashok Leyland cargo truck with tarpaulin-covered freight travelling on an Indian expressway."
                        width="1400"
                        height="933"
                        loading="lazy"
                        decoding="async"
                        data-parallax="0.035"
                    >
                </div>
            </figure>
            <div class="about-history__copy" data-reveal>
                <p class="eyebrow">OUR STORY</p>
                <h2 class="section-heading" id="about-history-title">Built on dependable <span class="heading-accent">freight coordination</span></h2>
                <p class="about-history__lead">Since 2015, ATYUSHA LOGISTICS LLP has supported industrial and commercial businesses with reliable road freight coordination. From vehicle placement and dispatch planning to delivery coordination, we help businesses move cargo with confidence.</p>
                <p>Today we coordinate FTL and PTL movements, primary and secondary transportation, last-mile delivery and reverse logistics, with a fleet from the Tata Ace to container trucks.</p>
                <dl class="about-history__facts">
                    <div>
                        <dt><span data-counter="4000" data-suffix="+">4000+</span></dt>
                        <dd>Vehicle placements since 2015</dd>
                    </div>
                    <div>
                        <dt><span data-counter="30" data-suffix="+">30+</span></dt>
                        <dd>Business customers served</dd>
                    </div>
                    <div>
                        <dt><span data-counter="5">5</span></dt>
                        <dd>Vehicle categories, Tata Ace to container trucks</dd>
                    </div>
                </dl>
                <a class="text-link" href="{{ route('services') }}">Explore our transport services <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>

    <section class="about-principles section" aria-labelledby="about-principles-title">
        <div class="container">
            <div class="about-principles__heading" data-reveal>
                <p class="eyebrow">OPERATING PRINCIPLES</p>
                <h2 class="section-heading" id="about-principles-title">How we run <span class="heading-accent">the operation</span></h2>
                <p class="section-intro">Our approach to governance, safety, and compliance shapes every movement we coordinate.</p>
            </div>

            <div class="about-principles__grid">
                <article class="about-principle-card" data-reveal>
                    <span class="about-principle-card__number" aria-hidden="true">01</span>
                    <span class="about-principle-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M12 3.5v16.8M5.5 7.2h13M5.5 7.2 2.8 12h5.4L5.5 7.2Zm13 0-2.7 4.8h5.4l-2.7-4.8ZM5 20.5h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <h3>Corporate governance</h3>
                    <p>Clear account coordination, documented dispatch processes, and accountable management for every corporate freight engagement.</p>
                </article>

                <article class="about-principle-card" data-reveal>
                    <span class="about-principle-card__number" aria-hidden="true">02</span>
                    <span class="about-principle-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="m12 3.5 7 2.6v5.4c0 4.1-2.7 7.2-7 9-4.3-1.8-7-4.9-7-9V6.1l7-2.6Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                            <path d="m8.8 11.8 2.1 2.1 4.5-4.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <h3>Road safety discipline</h3>
                    <p>Driver placement and vehicle readiness are managed against defined safety standards before any cargo is dispatched.</p>
                </article>

                <article class="about-principle-card" data-reveal>
                    <span class="about-principle-card__number" aria-hidden="true">03</span>
                    <span class="about-principle-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M6.5 3.5h7l4 4v13h-11v-17Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                            <path d="M13.5 3.5v4h4M9 12h6M9 15.5h6m-6 3.5h3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <h3>Statutory compliance</h3>
                    <p>E-way billing support and commercial documentation are handled in line with logistics regulations, with POD and E-POD captured at delivery.</p>
                </article>
            </div>
        </div>
    </section>
@endsection
