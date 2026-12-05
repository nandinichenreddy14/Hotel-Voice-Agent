<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HotelInfoController extends Controller
{
    /**
     * Display comprehensive hotel policies, dining, and amenities.
     */
    public function index()
    {
        // Realistic hotel specifications matching data/hotel_info.json
        $hotelInfo = [
            'name' => 'Sunrise Grand Hotel',
            'tagline' => 'A Sanctuary of Coastal Elegance & Bespoke Hospitality',
            'rating' => '5-Star Luxury Heritage',
            'address' => '104 Marine Promenade, Golden Bay, Oceanfront Sector',
            'phone' => '+91 (022) 800-SUNRISE (786-7473)',
            'email' => 'concierge@sunrisegrandhotel.com',
            'front_desk' => '24/7 Multilingual Front Desk & Dedicated AI Concierge',
            
            // Core policies
            'check_in' => '2:00 PM',
            'check_out' => '11:00 AM',
            'early_check_in' => 'Subject to availability upon advance notice',
            'late_check_out' => 'Complimentary up to 1:00 PM for Club guests',
            
            // WiFi
            'wifi' => [
                'network' => 'SunriseGrand_Guest_Ultra',
                'speed' => '500 Mbps Dedicated Fiber',
                'encryption' => 'WPA3 Enterprise Secure',
                'access' => 'Complimentary throughout all rooms, lounges, poolside, and gardens',
                'support' => '24/7 in-room IT concierge assistance'
            ],

            // Dining & Breakfast
            'restaurant' => [
                'name' => 'Aura Signature Dining & Terrace',
                'hours' => 'Open daily from 7:00 AM to 10:00 PM',
                'cuisine' => 'Coastal Contemporary & Royal Mughlai / Continental Fusion',
                'chef' => 'Executive Chef Jean-Luc Laurent',
                'dress_code' => 'Smart Casual'
            ],
            'breakfast' => [
                'name' => 'The Imperial Morning Buffet & Live Egg Station',
                'hours' => 'Served daily from 7:00 AM to 10:00 AM',
                'inclusion' => 'Complimentary for Deluxe and Suite bookings; à la carte available for Standard rooms',
                'highlights' => 'Artisanal sourdough, fresh tropical juices, organic detox shots, customized omelette bar'
            ],

            // Wellness & Fitness
            'gym' => [
                'name' => 'TechnoGym Sky Fitness Center',
                'hours' => 'Open 24 hours daily with secure room key access',
                'equipment' => 'Cardio treadmills with virtual trails, free weights up to 40kg, Pilates reformer, yoga mats',
                'amenities' => 'Chilled eucalyptus towels, infused fruit water, certified fitness instructors (7 AM – 7 PM)'
            ],
            'pool' => [
                'name' => 'Skyline Infinity Heated Pool & Cabanas',
                'hours' => 'Swimming pool is open from 6:00 AM to 9:00 PM',
                'depth' => '1.2m to 2.1m (Supervised shallow zone for children)',
                'temperature' => 'Heated to a comfortable 28°C / 82°F year-round',
                'bar' => 'Poolside cocktail and smoothie service available 11 AM – 8 PM'
            ],

            // Parking & Transportation
            'parking' => [
                'type' => 'Free White-Glove Valet Parking',
                'security' => 'Covered multi-tier parking with 24/7 CCTV & security personnel',
                'ev_charging' => '6x Universal 22kW AC chargers & 2x 150kW DC Tesla Superchargers',
                'limousine' => 'Mercedes S-Class & Maybach airport transfers on request'
            ]
        ];

        return view('hotel-info', compact('hotelInfo'));
    }
}
