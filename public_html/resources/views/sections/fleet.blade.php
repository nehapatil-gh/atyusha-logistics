@php
    $fleetVehicles = [
        ['name' => 'Tata Ace', 'detail' => 'Mini truck for local runs, small consignments and last-mile drops.'],
        ['name' => 'Tata 407', 'detail' => 'Light truck for city distribution and regional part loads.'],
        ['name' => 'Tata 709 / 909', 'detail' => 'Medium-duty truck for regional industrial and commercial freight.'],
        ['name' => '22 FT Vehicles', 'detail' => 'Long-body trucks for full truck load and bulk industrial cargo.'],
        ['name' => 'Container Trucks', 'detail' => 'Container truck transportation for high-volume, long-distance freight.'],
    ];

    $fleetGallery = [
        ['image' => 'images/atyusha-branded/atyusha-container-truck-highway.webp', 'width' => 1280, 'height' => 689, 'layout' => 'wide', 'position' => '50% 55%', 'caption' => 'Container truck', 'alt' => 'ATYUSHA LOGISTICS LLP container truck hauling a branded blue container on the highway.'],
        ['image' => 'images/atyusha-branded/atyusha-box-truck-yard.webp', 'width' => 1448, 'height' => 1086, 'layout' => 'tall', 'position' => '40% 50%', 'caption' => 'Closed-body truck', 'alt' => 'ATYUSHA LOGISTICS LLP closed-body truck with orange cab and branded cargo box.'],
        ['image' => 'images/atyusha-branded/atyusha-tata-ace-ev.webp', 'width' => 1920, 'height' => 1314, 'layout' => 'tall', 'position' => '48% 55%', 'caption' => 'Tata Ace EV', 'alt' => 'ATYUSHA LOGISTICS LLP branded Tata Ace EV mini truck in motion.'],
        ['image' => 'images/atyusha-branded/hero-truck.webp', 'width' => 1600, 'height' => 1200, 'layout' => 'wide', 'position' => '50% 62%', 'caption' => 'Open-body truck', 'alt' => 'ATYUSHA LOGISTICS LLP open-body truck on the road at dusk.'],
    ];
@endphp

<section class="fleet-x section" id="fleet" aria-labelledby="fleet-title">
    <div class="container fleet-x__layout">
        <div class="fleet-x__gallery" role="list" aria-label="Photographs of ATYUSHA LOGISTICS LLP trucks">
            @foreach ($fleetGallery as $photo)
                <figure class="fleet-shot fleet-shot--{{ $photo['layout'] }}" role="listitem" data-reveal="media">
                    <div class="fleet-shot__frame">
                        <img
                            src="{{ asset($photo['image']) }}"
                            srcset="{{ asset(str_replace('.webp', '-960.webp', $photo['image'])) }} 960w, {{ asset($photo['image']) }} {{ $photo['width'] }}w"
                            sizes="{{ $photo['layout'] === 'wide' ? '(max-width: 991px) 92vw, 640px' : '(max-width: 575px) 92vw, (max-width: 991px) 46vw, 320px' }}"
                            alt="{{ $photo['alt'] }}"
                            width="{{ $photo['width'] }}"
                            height="{{ $photo['height'] }}"
                            style="object-position: {{ $photo['position'] }}"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>
                    <figcaption class="fleet-shot__caption">{{ $photo['caption'] }}</figcaption>
                </figure>
            @endforeach
        </div>

        <div class="fleet-x__body" data-reveal>
            <p class="eyebrow">Fleet &amp; infrastructure</p>
            <h2 class="section-heading" id="fleet-title">Vehicles matched <span class="heading-accent">to the cargo</span></h2>
            <p class="section-intro">From the Tata Ace for local drops to 22 FT vehicles and container trucks for long-haul loads, we place trucks sized to your consignment, route and timeline.</p>

            <p class="fleet-x__count"><strong>{{ count($fleetVehicles) }}</strong> vehicle categories, Tata Ace to container trucks</p>
            <ol class="fleet-x__list">
                @foreach ($fleetVehicles as $vehicle)
                    <li>
                        <span class="fleet-x__num" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span><strong>{{ $vehicle['name'] }}</strong>{{ $vehicle['detail'] }}</span>
                    </li>
                @endforeach
            </ol>

            <div class="fleet-x__load">
                <p><strong>Full load or shared capacity.</strong> We support Full Truck Load (FTL) and Part Truck Load (PTL) requirements. Available capacity depends on route, timing, load requirements and current operations.</p>
                <a class="arrow-link" href="#contact">Request capacity <span class="arrow-link__line" aria-hidden="true"></span></a>
            </div>
        </div>
    </div>
</section>
