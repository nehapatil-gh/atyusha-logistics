<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_homepage_displays_company_details_and_transport_services(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertViewIs('pages.home')
            ->assertSee('ATYUSHA LOGISTICS LLP')
            ->assertSee('Logistics company in Pune')
            ->assertSee('Industrial road freight from Pune, <span class="hero__accent">delivered with precision.</span>', false)
            ->assertSee('ATYUSHA LOGISTICS LLP is a road transport company in Ranjangaon Ganpati, Pune, moving full truck load (FTL) and part truck load (PTL) freight for manufacturing, FMCG, industrial and corporate businesses across Maharashtra and India.')
            ->assertSee('Request a Freight Quote')
            ->assertSee('Explore Transport Services')
            ->assertSee('Our trusted partners')
            ->assertSee('client-partner-marquee--right-to-left', false)
            ->assertSee('Britannia Industries Ltd.')
            ->assertSee('ITC Ltd.')
            ->assertSee('Whirlpool of India')
            ->assertSee('LG Electronics')
            ->assertSee('Minds Corp. Ltd.')
            ->assertSee('Atharva Metal Pvt. Ltd.')
            ->assertSee('alt="Britannia Industries Ltd."', false)
            ->assertSee('alt="ITC Ltd."', false)
            ->assertDontSee('Client names are listed as supplied in the company profile.')
            ->assertSee('Verified operating scale')
            ->assertSee('Road freight capacity proven since 2015')
            ->assertSee('4000+')
            ->assertSee('30+')
            ->assertSee('₹3 Cr')
            ->assertSee('Freight transportation services')
            ->assertSeeText('Road transport services for every load size')
            ->assertSee('Full truck load (FTL) transport')
            ->assertSee('Part truck load (PTL) transport')
            ->assertSee('Primary transportation')
            ->assertSee('Secondary distribution')
            ->assertSee('Last-mile delivery')
            ->assertSeeText('Vehicles matched to the cargo')
            ->assertSee('Dispatch coordination')
            ->assertSee('Road safety and vehicle readiness')
            ->assertSee('Documentation and compliance')
            ->assertSee('Sector trust')
            ->assertSeeText('Serving manufacturing, FMCG, industrial and corporate operations across India with dependable freight coordination.')
            ->assertSee('Growth since 2015')
            ->assertSee('ATYUSHA LOGISTICS LLP founded to coordinate road freight for industrial cargo.')
            ->assertSee('4000+ vehicle placements and 30+ customers supported by 24/7 operational support and MIS reporting.')
            ->assertSeeText('Request a freight quote')
            ->assertSee(route('about'), false)
            ->assertSee(route('services'), false)
            ->assertSee(route('fleet'), false)
            ->assertSee(route('clients'), false)
            ->assertSee(route('contact'), false)
            ->assertSee('images/fleet/indian-highway-truck.jpg', false)
            ->assertSee('images/fleet/tata-ace.jpg', false)
            ->assertSee('images/fleet/tata-407-truck.jpg', false)
            ->assertSee('images/fleet/tata-909-truck.jpg', false)
            ->assertSee('images/fleet/indian-container-truck.jpg', false)
            ->assertSee('images/fleet/container-truck-nh17.jpg', false)
            ->assertDontSee('atyusha-branded/fleet', false)
            ->assertDontSee('atyusha-container-truck.webp', false)
            ->assertDontSee('fleet-photo-credit', false)
            ->assertDontSee('Photos via Wikimedia Commons')
            ->assertSee('images/atyusha-logo.jpg')
            ->assertSee('Fleet & Infrastructure')
            ->assertSee('Office No. 39, Mahaganapati Vyapar Sankul, Ranjangaon Ganpati, Pune, Maharashtra – 412209, India')
            ->assertSee('mailto:AtyushaLogistics2@gmail.com', false)
            ->assertSee('tel:+91985032058', false)
            ->assertDontSee('Subscribe to our newsletter')
            ->assertDontSee('id="newsletter-email"', false)
            ->assertDontSee('Facebook')
            ->assertSee('Instagram')
            ->assertDontSee('TikTok')
            ->assertSee('WhatsApp')
            ->assertSeeInOrder(['Designed by Ventar Solutions', '&copy; 2026', 'ATYUSHA LOGISTICS LLP', 'All rights reserved.'], false);
    }

    public function test_homepage_has_seo_metadata_single_h1_and_verified_structured_data(): void
    {
        $response = $this->get('/')->assertOk();
        $html = $response->getContent();

        $response
            ->assertSee('<title>Logistics &amp; Transport Company in Pune | Atyusha Logistics</title>', false)
            ->assertSee('<meta name="description" content="Pune logistics and transport company since 2015. FTL, PTL, industrial and commercial road freight services across Maharashtra and India. Request a quote.">', false);

        $this->assertSame(1, substr_count($html, '<h1'));

        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $schemaMatch);
        $schema = json_decode($schemaMatch[1] ?? '', true);

        $this->assertSame('LocalBusiness', $schema['@type']);
        $this->assertSame('ATYUSHA LOGISTICS LLP', $schema['name']);
        $this->assertSame('2015', $schema['foundingDate']);
        $this->assertSame('412209', $schema['address']['postalCode']);
    }

    public function test_homepage_fleet_showcase_renders_five_circular_vehicle_photos(): void
    {
        $vehiclePhotos = [
            'Tata Ace' => 'tata-ace.jpg',
            'Tata 407' => 'tata-407-truck.jpg',
            'Tata 709 / 909' => 'tata-909-truck.jpg',
            '22 FT Vehicles' => 'indian-container-truck.jpg',
            'Container Trucks' => 'container-truck-nh17.jpg',
        ];

        $response = $this->get('/')
            ->assertOk()
            ->assertSee('<span class="heading-accent">to the cargo</span>', false)
            ->assertSee('From the Tata Ace for local drops to 22 FT vehicles and container trucks for long-haul loads, we place trucks sized to your consignment, route and timeline.')
            ->assertSee('data-fleet-orbit', false)
            ->assertDontSee('fleet-capacity-showcase', false)
            ->assertDontSee('fleet-showcase-image', false);

        foreach ($vehiclePhotos as $vehicleName => $photo) {
            $this->assertFileExists(public_path('images/fleet/'.$photo));
            $response->assertSee($vehicleName)
                ->assertSee('src="'.asset('images/fleet/'.$photo).'"', false);
        }

        $this->assertSame(5, substr_count($response->getContent(), 'class="fleet-orbit__item"'));
    }
}
