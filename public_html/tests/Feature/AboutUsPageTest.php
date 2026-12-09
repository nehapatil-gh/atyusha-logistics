<?php

namespace Tests\Feature;

use Tests\TestCase;

class AboutUsPageTest extends TestCase
{
    public function test_about_page_displays_the_supplied_content_and_uses_shared_navigation(): void
    {
        $response = $this->get('/about');

        $response->assertOk()
            ->assertViewIs('pages.about')
            ->assertSee('ABOUT ATYUSHA LOGISTICS')
            ->assertSee('Structured road freight. <span class="hero__accent">Built on trust since 2015.</span>', false)
            ->assertSee('ATYUSHA LOGISTICS LLP is a logistics company in Pune coordinating industrial and commercial road freight')
            ->assertSee('OUR STORY')
            ->assertSeeText('Built on dependable freight coordination')
            ->assertSee('Since 2015, ATYUSHA LOGISTICS LLP has supported industrial and commercial businesses with reliable road freight coordination. From vehicle placement and dispatch planning to delivery coordination, we help businesses move cargo with confidence.')
            ->assertSee('images/fleet/indian-container-truck.jpg', false)
            ->assertDontSee('images/fleet/indian-cargo-truck.jpg', false)
            ->assertSeeInOrder([
                '<dt><span data-counter="4000" data-suffix="+">4000+</span></dt>',
                'Vehicle placements since 2015',
                '<span data-counter="30" data-suffix="+">30+</span>',
                '<span data-counter="5">5</span>',
            ], false)
            ->assertDontSee('about-history__badge', false)
            ->assertSee('OPERATING PRINCIPLES')
            ->assertSeeText('How we run the operation')
            ->assertSee('Our approach to governance, safety, and compliance shapes every movement we coordinate.')
            ->assertSee('Corporate governance')
            ->assertSee('Clear account coordination, documented dispatch processes, and accountable management for every corporate freight engagement.')
            ->assertSee('Road safety discipline')
            ->assertSee('Driver placement and vehicle readiness are managed against defined safety standards before any cargo is dispatched.')
            ->assertSee('Statutory compliance')
            ->assertSee('E-way billing support and commercial documentation are handled in line with logistics regulations, with POD and E-POD captured at delivery.')
            ->assertSee('images/atyusha-logo.jpg')
            ->assertSee('href="'.route('home').'"', false)
            ->assertSee('href="'.route('about').'" aria-current="page">About Us</a>', false)
            ->assertSee('Menu')
            ->assertSee('Home')
            ->assertSee('About Us')
            ->assertSee('Services')
            ->assertSee('Fleet & Infrastructure')
            ->assertSee('Operations')
            ->assertSee('Our Clients')
            ->assertSee('Contact')
            ->assertSee('Contacts')
            ->assertSee('AtyushaLogistics2@gmail.com')
            ->assertSee('+91 985032058')
            ->assertSee('Socials')
            ->assertDontSee('Facebook')
            ->assertSee('Instagram')
            ->assertDontSee('TikTok')
            ->assertSee('WhatsApp')
            ->assertDontSee('Subscribe to our newsletter')
            ->assertSeeInOrder(['Designed by Ventar Solutions', '&copy; 2026', 'ATYUSHA LOGISTICS LLP', 'All rights reserved.'], false);
    }

    public function test_home_navigation_remains_active_on_the_homepage(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('href="#home" aria-current="page">Home</a>', false)
            ->assertDontSee('href="'.route('about').'" aria-current="page">About Us</a>', false);
    }
}
