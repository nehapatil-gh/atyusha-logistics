<?php

namespace Tests\Feature;

use Tests\TestCase;

class ClientsPageTest extends TestCase
{
    public function test_clients_page_renders_partner_marquee_without_disclaimer_and_footer(): void
    {
        foreach (['britannia.png', 'itc.webp', 'whirlpool.svg', 'lg.svg'] as $logo) {
            $this->assertFileExists(public_path('images/clients/'.$logo));
        }

        $response = $this->get('/clients');

        $response
            ->assertOk()
            ->assertViewIs('pages.clients')
            ->assertSee('CUSTOMER PARTNERS')
            ->assertSee('Relationships built')
            ->assertSee('on dependable service.')
            ->assertSee('Our company profile references customers across manufacturing, FMCG and industrial sectors.')
            ->assertSee('Our Trusted Partners')
            ->assertSee('Britannia Industries Ltd.')
            ->assertSee('ITC Ltd.')
            ->assertSee('Whirlpool of India')
            ->assertSee('LG Electronics')
            ->assertSee('Minds Corp. Ltd.')
            ->assertSee('Atharva Metal Pvt. Ltd.')
            ->assertSee('alt="Britannia Industries Ltd."', false)
            ->assertSee('alt="ITC Ltd."', false)
            ->assertSee('alt="Whirlpool of India"', false)
            ->assertSee('alt="LG Electronics"', false)
            ->assertSee('<span class="client-partner-marquee__name">Minds Corp. Ltd.</span>', false)
            ->assertSee('<span class="client-partner-marquee__name">Atharva Metal Pvt. Ltd.</span>', false)
            ->assertSee('aria-hidden="true"', false)
            ->assertSee('alt=""', false)
            ->assertSee('class="client-partner-marquee__group"', false)
            ->assertDontSee('clients-page__grid', false)
            ->assertDontSee('Client names are listed as supplied in the company profile.')
            ->assertSee("Let's make your logistics simpler.", false)
            ->assertSee('href="'.route('contact').'"', false)
            ->assertSee('Contact Us ↗')
            ->assertSee('Complete Logistics Solutions. Reliable movement, responsible service, and logistics built around your business.')
            ->assertSee('Fleet &amp; Capacity', false)
            ->assertSee('Atyusha Logistics LLP')
            ->assertSee('+91 985032058')
            ->assertSee('+91 712392332')
            ->assertSee('+91 970247847')
            ->assertSee('AtyushaLogistics2@gmail.com')
            ->assertSee('© 2026 Atyusha Logistics LLP. All rights reserved.');

        $this->assertSame(2, substr_count($response->getContent(), 'class="client-partner-marquee__group"'));
    }

    public function test_clients_navigation_item_is_active_on_the_clients_page(): void
    {
        $this->get('/clients')
            ->assertOk()
            ->assertSee('href="'.route('clients').'" aria-current="page">Our Clients</a>', false);
    }
}
