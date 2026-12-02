@extends('layouts.app')

@section('title', 'Customer Partners | ATYUSHA LOGISTICS LLP')
@section('meta_description', 'Our company profile references customers across manufacturing, FMCG and industrial sectors.')

@section('content')
    <section class="clients-page-hero" aria-labelledby="clients-page-title">
        <div class="container clients-page-hero__inner">
            <p class="eyebrow clients-page-hero__eyebrow">CUSTOMER PARTNERS</p>
            <h1 id="clients-page-title">Relationships built<br>on dependable service.</h1>
            <p>Our company profile references customers across manufacturing, FMCG and industrial sectors.</p>
        </div>
    </section>

    <section class="clients-page-section section" aria-labelledby="clients-page-list-title">
        <div class="container">
            <div class="clients-page-section__heading">
                <p class="eyebrow">Our Trusted Partners</p>
                <h2 id="clients-page-list-title">Customer partners</h2>
            </div>

            <x-client-partner-marquee />
        </div>
    </section>

    <section class="clients-page-cta" aria-labelledby="clients-page-cta-title">
        <div class="container clients-page-cta__inner">
            <div>
                <p class="eyebrow">PARTNER WITH US</p>
                <h2 id="clients-page-cta-title">Let's make your logistics simpler.</h2>
            </div>
            <a class="clients-page-cta__button" href="{{ route('contact') }}">Contact Us ↗</a>
        </div>
    </section>
@endsection
