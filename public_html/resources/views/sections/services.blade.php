@php
    $services = \App\Http\Controllers\ServicesController::SERVICES;
@endphp

<section class="svc-showcase section" id="services" aria-labelledby="services-title">
    <div class="container">
        <div class="svc-rail-head">
            <div class="service-scope__heading" data-reveal>
                <p class="eyebrow">Freight transportation services</p>
                <h2 class="section-heading" id="services-title">Road transport services for <span class="heading-accent">every load size</span></h2>
                <p class="section-intro">From full truck load and part truck load transport to primary, secondary and last-mile movement, we plan industrial and commercial goods transportation around your supply chain.</p>
            </div>
            <div class="slider-controls">
                <button class="slider-button" type="button" data-slider-prev aria-controls="services-track" aria-label="Previous service">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M19 12H5m6-6-6 6 6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </button>
                <button class="slider-button" type="button" data-slider-next aria-controls="services-track" aria-label="Next service">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </button>
            </div>
        </div>

        <div class="svc-showcase__slider" data-slider data-reveal>
            <ol class="svc-index__list svc-showcase__tabs" aria-label="Choose a service">
                @foreach ($services as $service)
                    <li><a href="#{{ $service['slug'] }}" data-slider-tab><span>{{ $service['number'] }}</span>{{ $service['title'] }}</a></li>
                @endforeach
            </ol>

            <ul class="slider-track" id="services-track" data-slider-track tabindex="0" aria-label="Transport services">
                @foreach ($services as $service)
                    <li class="svc-slide" id="{{ $service['slug'] }}">
                        <article class="svc-slide__inner" aria-labelledby="{{ $service['slug'] }}-title">
                            <figure class="svc-slide__media media-zoom">
                                <img
                                    src="{{ asset($service['image']) }}"
                                    srcset="{{ asset(str_replace('.webp', '-960.webp', $service['image'])) }} 960w, {{ asset($service['image']) }} {{ $service['width'] }}w"
                                    sizes="(max-width: 991px) 90vw, 680px"
                                    alt="{{ $service['alt'] }}"
                                    width="{{ $service['width'] }}"
                                    height="{{ $service['height'] }}"
                                    loading="lazy"
                                    decoding="async"
                                    draggable="false"
                                    style="object-position: {{ $service['position'] }}"
                                >
                                <span class="svc-feature__tag">{{ $service['type'] }}</span>
                                <span class="svc-slide__num" aria-hidden="true">{{ $service['number'] }}</span>
                            </figure>
                            <div class="svc-slide__body">
                                <p class="svc-feature__type">Service {{ $service['number'] }} / 06</p>
                                <h3 id="{{ $service['slug'] }}-title">{{ $service['title'] }}</h3>
                                <p class="svc-feature__text">{{ $service['description'] }}</p>
                                <ul class="svc-feature__points">
                                    @foreach ($service['points'] as $point)
                                        <li>{{ $point }}</li>
                                    @endforeach
                                </ul>
                                <dl class="svc-feature__meta">
                                    <dt>Typical vehicles</dt>
                                    <dd>{{ $service['vehicles'] }}</dd>
                                </dl>
                                <a class="arrow-link" href="#contact" data-select-service="{{ $service['title'] }}">
                                    {{ $service['cta'] }}<span class="visually-hidden">: {{ $service['title'] }}</span>
                                    <span class="arrow-link__line" aria-hidden="true"></span>
                                </a>
                            </div>
                        </article>
                    </li>
                @endforeach
            </ul>

            <div class="slider-footer">
                <div class="slider-progress" data-slider-progress aria-hidden="true"></div>
            </div>
        </div>
    </div>
</section>
