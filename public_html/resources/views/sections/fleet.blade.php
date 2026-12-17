@php
    $fleetVehicles = array_map(fn (int $vehicle): array => [
        'name' => \App\Models\SiteContent::text('fleet.vehicle_'.$vehicle.'_name'),
        'detail' => \App\Models\SiteContent::text('fleet.vehicle_'.$vehicle.'_detail'),
    ], [1, 2, 3, 4, 5]);

    $fleetGallery = [
        ['image' => 'images/atyusha-branded/atyusha-container-truck-highway.webp', 'width' => 1280, 'height' => 689, 'layout' => 'wide', 'position' => '50% 55%', 'caption' => \App\Models\SiteContent::text('fleet.photo_1_caption'), 'alt' => 'ATYUSHA LOGISTICS LLP container truck hauling a branded blue container on the highway.'],
        ['image' => 'images/atyusha-branded/atyusha-box-truck-yard.webp', 'width' => 1448, 'height' => 1086, 'layout' => 'tall', 'position' => '40% 50%', 'caption' => \App\Models\SiteContent::text('fleet.photo_2_caption'), 'alt' => 'ATYUSHA LOGISTICS LLP closed-body truck with orange cab and branded cargo box.'],
        ['image' => 'images/atyusha-branded/atyusha-tata-ace-ev.webp', 'width' => 1920, 'height' => 1314, 'layout' => 'tall', 'position' => '48% 55%', 'caption' => \App\Models\SiteContent::text('fleet.photo_3_caption'), 'alt' => 'ATYUSHA LOGISTICS LLP branded Tata Ace EV mini truck in motion.'],
        ['image' => 'images/atyusha-branded/hero-truck.webp', 'width' => 1600, 'height' => 1200, 'layout' => 'wide', 'position' => '50% 62%', 'caption' => \App\Models\SiteContent::text('fleet.photo_4_caption'), 'alt' => 'ATYUSHA LOGISTICS LLP open-body truck on the road at dusk.'],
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
            <p class="eyebrow">@content('fleet.eyebrow')</p>
            <h2 class="section-heading" id="fleet-title">@content('fleet.title') <span class="heading-accent">@content('fleet.title_accent')</span></h2>
            <p class="section-intro">@content('fleet.intro')</p>

            <p class="fleet-x__count"><strong>{{ count($fleetVehicles) }}</strong> @content('fleet.count_text')</p>
            <ol class="fleet-x__list">
                @foreach ($fleetVehicles as $vehicle)
                    <li>
                        <span class="fleet-x__num" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span><strong>{{ $vehicle['name'] }}</strong>{{ $vehicle['detail'] }}</span>
                    </li>
                @endforeach
            </ol>

            <div class="fleet-x__load">
                <p><strong>@content('fleet.capacity_title')</strong> @content('fleet.capacity_text')</p>
                <a class="arrow-link" href="#contact">@content('fleet.capacity_cta') <span class="arrow-link__line" aria-hidden="true"></span></a>
            </div>
        </div>
    </div>
</section>
