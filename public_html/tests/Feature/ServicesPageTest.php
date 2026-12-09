<?php

namespace Tests\Feature;

use Tests\TestCase;

class ServicesPageTest extends TestCase
{
    public function test_services_page_renders_all_services_principles_and_footer(): void
    {
        $this->get('/services')
            ->assertOk()
            ->assertViewIs('pages.services')
            ->assertSee('<title>Road Freight &amp; Logistics Services | ATYUSHA LOGISTICS LLP</title>', false)
            ->assertSee('OUR SERVICES')
            ->assertSee('End-to-end logistics')
            ->assertSee('for every movement.')
            ->assertSee('Transportation and distribution solutions tailored to shipment size and operational needs.')
            ->assertSeeText('Industrial and commercial road freight, planned around your load')
            ->assertSee('Full Truck Load (FTL)')
            ->assertSee('Part Truck Load (PTL)')
            ->assertSee('Primary Transportation')
            ->assertSee('Secondary Distribution')
            ->assertSee('Last-Mile Delivery')
            ->assertSee('Reverse Logistics')
            ->assertDontSee('Operationally coordinated service to support your supply chain with clear communication and adaptable execution.')
            ->assertSee('Responsive, practical')
            ->assertSee('and accountable.')
            ->assertSee('Shipment-focused planning')
            ->assertSee('Coordination with customers and transport partners')
            ->assertSee('Flexible vehicle and load options')
            ->assertSee('Support across primary and distribution movements')
            ->assertSee('Long-term service relationship mindset')
            ->assertSee('Atyusha Logistics LLP')
            ->assertSee('Complete Logistics Solutions. Reliable movement, responsible service, and logistics built around your business.')
            ->assertSee('href="/admin"', false)
            ->assertSee('© 2026 Atyusha Logistics LLP. All rights reserved.');
    }

    public function test_each_service_card_has_its_own_photo_description_and_link(): void
    {
        $response = $this->get('/services')->assertOk();

        $response->assertSeeInOrder([
            'images/fleet/indian-highway-truck.jpg',
            'Full truck load transportation across India',
            'images/fleet/tata-407-truck.jpg',
            'Part truck load services for smaller consignments',
            'images/fleet/container-truck-nh17.jpg',
            'Primary freight transportation from manufacturing plants',
            'images/fleet/tata-709-909.jpg',
            'Secondary distribution logistics',
            'images/fleet/tata-ace.jpg',
            'Last mile delivery services',
            'images/fleet/indian-cargo-truck.jpg',
            'Reverse logistics services for returned goods',
        ], false);

        $content = $response->getContent();

        $this->assertSame(6, substr_count($content, 'class="services-page__card"'));
        $this->assertSame(6, substr_count($content, 'class="services-page__link" href="'.route('contact').'"'));
        $this->assertSame(0, substr_count($content, 'alt=""'));
    }

    public function test_services_navigation_points_to_the_named_route(): void
    {
        $this->get('/services')
            ->assertOk()
            ->assertSee('href="'.route('services').'" aria-current="page">Services</a>', false);
    }
}
