<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ServicesController extends Controller
{
    /**
     * @var list<array{number: string, title: string, type: string, description: string, image: string, alt: string, width: int, height: int, position: string}>
     */
    private const SERVICES = [
        [
            'number' => '01',
            'title' => 'Full Truck Load (FTL)',
            'type' => 'Dedicated vehicle',
            'description' => 'Full truck load transportation across India with a dedicated vehicle for your consignment, moving bulk industrial and commercial cargo point to point on a single schedule.',
            'image' => 'indian-highway-truck.jpg',
            'alt' => 'Ashok Leyland tractor-trailer with a fully tarpaulin-covered load travelling on an Indian highway.',
            'width' => 1400,
            'height' => 1050,
            'position' => '38% 50%',
        ],
        [
            'number' => '02',
            'title' => 'Part Truck Load (PTL)',
            'type' => 'Shared capacity',
            'description' => 'Part truck load services for smaller consignments, consolidated with compatible loads on shared routes so your goods move without waiting to fill a full truck.',
            'image' => 'tata-407-truck.jpg',
            'alt' => 'Tata light commercial truck with a tarpaulin-covered part load parked at an Indian depot.',
            'width' => 1280,
            'height' => 720,
            'position' => '55% 60%',
        ],
        [
            'number' => '03',
            'title' => 'Primary Transportation',
            'type' => 'Plant to warehouse',
            'description' => 'Primary freight transportation from manufacturing plants and suppliers to warehouses and depots, planned around your production schedules and route requirements.',
            'image' => 'container-truck-nh17.jpg',
            'alt' => 'Indian container truck carrying a shipping container along a highway.',
            'width' => 1280,
            'height' => 1018,
            'position' => '50% 55%',
        ],
        [
            'number' => '04',
            'title' => 'Secondary Distribution',
            'type' => 'Depot to market',
            'description' => 'Secondary distribution logistics that move goods from warehouses and depots onward to distributors, dealers and regional markets, coordinated with your team.',
            'image' => 'tata-709-909.jpg',
            'alt' => 'Tata box-body goods carrier on an Indian expressway.',
            'width' => 1400,
            'height' => 933,
            'position' => '62% 55%',
        ],
        [
            'number' => '05',
            'title' => 'Last-Mile Delivery',
            'type' => 'Final delivery',
            'description' => 'Last mile delivery services using light commercial vehicles such as the Tata Ace, taking goods to the business or customer address with POD captured at delivery.',
            'image' => 'tata-ace.jpg',
            'alt' => 'Tata Ace mini truck loaded with boxed goods, water tanks and pipes for local delivery.',
            'width' => 1920,
            'height' => 1440,
            'position' => '45% 60%',
        ],
        [
            'number' => '06',
            'title' => 'Reverse Logistics',
            'type' => 'Returns and recovery',
            'description' => 'Reverse logistics services for returned goods, packaging and materials, collected from the market and moved back to your warehouse or plant.',
            'image' => 'indian-cargo-truck.jpg',
            'alt' => 'Loaded Indian goods trucks lined up at the roadside, seen from the rear.',
            'width' => 1400,
            'height' => 933,
            'position' => '72% 50%',
        ],
    ];

    public function index(): View
    {
        return view('pages.services', [
            'services' => self::SERVICES,
        ]);
    }
}
