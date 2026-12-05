<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the luxury hotel homepage.
     */
    public function index()
    {
        // Hotel facilities and curated luxury offerings
        $facilities = [
            [
                'id' => 'dining',
                'name' => 'Aura Fine Dining & Lounge',
                'category' => 'Gastronomy',
                'description' => 'Michelin-inspired world cuisine and handcrafted cocktails in an ambient panoramic setting.',
                'timing' => '7:00 AM – 10:00 PM',
                'icon' => 'fa-utensils',
                'tag' => 'Signature',
                'image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'id' => 'pool',
                'name' => 'Rooftop Heated Infinity Pool',
                'category' => 'Wellness',
                'description' => 'Temperature-controlled skyline pool offering breathtaking sunset vistas and poolside cabanas.',
                'timing' => '6:00 AM – 9:00 PM',
                'icon' => 'fa-water-ladder',
                'tag' => 'Scenic View',
                'image' => 'https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'id' => 'gym',
                'name' => 'TechnoGym Wellness Club',
                'category' => 'Fitness',
                'description' => '24/7 high-performance cardio, free weights, and on-demand personal concierge coaching.',
                'timing' => 'Open 24 Hours',
                'icon' => 'fa-dumbbell',
                'tag' => '24/7 Access',
                'image' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'id' => 'spa',
                'name' => 'The Imperial Ayurveda & Spa',
                'category' => 'Rejuvenation',
                'description' => 'Holistic botanical massages, Turkish hammam baths, and restorative aromatherapy treatments.',
                'timing' => '8:00 AM – 8:00 PM',
                'icon' => 'fa-spa',
                'tag' => 'Luxury Care',
                'image' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'id' => 'valet',
                'name' => 'Valet & Tesla Superchargers',
                'category' => 'Convenience',
                'description' => 'Complimentary 24/7 white-glove valet parking and universal high-speed EV charging stations.',
                'timing' => '24/7 Available',
                'icon' => 'fa-car-side',
                'tag' => 'Complimentary',
                'image' => 'https://images.unsplash.com/photo-1506521781263-d8422e82f27a?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'id' => 'conference',
                'name' => 'The Grand Ballroom & Executive Suites',
                'category' => 'Events',
                'description' => 'Acoustically tuned banquet hall with 8K presentation panels for summits and royal banquets.',
                'timing' => 'On Reservation',
                'icon' => 'fa-champagne-glasses',
                'tag' => 'Up to 350 Guests',
                'image' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=800&q=80'
            ],
        ];

        // Highlighted room accommodations matching data/bookings.json
        $featuredRooms = [
            [
                'type' => 'Standard Room',
                'price' => 2500,
                'rating' => 4.8,
                'reviews' => 142,
                'capacity' => '2 Adults',
                'size' => '340 sq ft',
                'bed' => 'King Comfort Bed',
                'features' => ['High-Speed 500 Mbps Wi-Fi', 'City Skyline View', 'Rain Shower', '55" 4K Smart TV', 'Artisanal Coffee Bar'],
                'image' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'type' => 'Deluxe Room',
                'price' => 4000,
                'badge' => 'Most Popular',
                'rating' => 4.9,
                'reviews' => 284,
                'capacity' => '2 Adults, 1 Child',
                'size' => '480 sq ft',
                'bed' => 'Super King Velvet Bed',
                'features' => ['Private Sunset Balcony', 'Deep Marble Soaking Tub', 'Complimentary Breakfast', 'Nespresso Atelier Machine', '24/7 Voice Concierge'],
                'image' => 'https://images.unsplash.com/photo-1591088398332-8a7791972843?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'type' => 'Presidential Suite',
                'price' => 7000,
                'badge' => 'Ultra Luxury',
                'rating' => 5.0,
                'reviews' => 96,
                'capacity' => '4 Adults',
                'size' => '950 sq ft',
                'bed' => '2 Master Suites',
                'features' => ['Private Hydrotherapy Jacuzzi', 'Dedicated 24/7 Butler Service', 'Executive VIP Club Access', 'Panoramic Ocean View', 'Airport Limousine Pickup'],
                'image' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80'
            ]
        ];

        return view('home', compact('facilities', 'featuredRooms'));
    }
}
