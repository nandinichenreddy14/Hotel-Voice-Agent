<?php

namespace App\Http\Controllers;

use App\Services\HotelAiClient;
use App\Services\HotelAiException;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(protected HotelAiClient $ai)
    {
    }

    /**
     * Display the room booking page with live inventory.
     * Room descriptions live here; availability comes from data/bookings.json
     * through the Python API.
     */
    public function index()
    {
        $rooms = [
            [
                'room_number' => 101,
                'name' => 'Standard Room (East Wing)',
                'type' => 'Standard',
                'category' => 'Executive Comfort',
                'price' => 2500,
                'original_price' => 3200,
                'available' => true,
                'rating' => 4.8,
                'capacity' => '2 Guests',
                'bed' => 'King Plush Bed',
                'view' => 'City Skyline View',
                'size' => '340 sq ft / 32 m²',
                'image' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=900&q=80',
                'amenities' => [
                    'Complimentary 500 Mbps Wi-Fi',
                    '55" 4K Samsung Smart TV',
                    'Rain Shower & Marble Vanity',
                    'Aromatherapy Bath Amenities',
                    'Coffee & Tea Maker',
                    'Electronic Laptop Safe'
                ],
                'badge' => 'Great Value'
            ],
            [
                'room_number' => 102,
                'name' => 'Standard Room (Garden Terrace)',
                'type' => 'Standard',
                'category' => 'Serene Garden',
                'price' => 2500,
                'original_price' => 3200,
                'available' => true,
                'rating' => 4.7,
                'capacity' => '2 Guests',
                'bed' => 'Queen Twin Beds',
                'view' => 'Courtyard Botanical Garden',
                'size' => '350 sq ft / 33 m²',
                'image' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=900&q=80',
                'amenities' => [
                    'Complimentary 500 Mbps Wi-Fi',
                    '55" 4K Smart TV',
                    'Garden Patio Walkout',
                    'Organic Herbal Toiletries',
                    'Silent In-Room Mini Fridge',
                    'Work Desk with Ergonomic Chair'
                ],
                'badge' => 'Quiet Zone'
            ],
            [
                'room_number' => 201,
                'name' => 'Deluxe Room (Ocean Panorama)',
                'type' => 'Deluxe',
                'category' => 'Premium Vista',
                'price' => 4000,
                'original_price' => 5200,
                'available' => true,
                'rating' => 4.9,
                'capacity' => '2 Adults + 1 Child',
                'bed' => 'California Super King',
                'view' => 'Panoramic Ocean & Sunset',
                'size' => '480 sq ft / 45 m²',
                'image' => 'https://images.unsplash.com/photo-1591088398332-8a7791972843?auto=format&fit=crop&w=900&q=80',
                'amenities' => [
                    'Private Sunset Balcony with Lounger',
                    'Deep Marble Soaking Tub & Rain Shower',
                    'Complimentary Full Gourmet Breakfast',
                    'Nespresso Atelier Coffee Bar',
                    'Smart In-Room Tablet & AI Voice Controller',
                    'Dyson Supersonic Hair Dryer'
                ],
                'badge' => 'Most Popular'
            ],
            [
                'room_number' => 202,
                'name' => 'Deluxe Room (Skyline Bay)',
                'type' => 'Deluxe',
                'category' => 'Sunset Bay',
                'price' => 4000,
                'original_price' => 5200,
                'available' => true,
                'rating' => 4.9,
                'capacity' => '2 Adults + 1 Child',
                'bed' => 'California Super King',
                'view' => 'Bay & Marina Lights',
                'size' => '490 sq ft / 46 m²',
                'image' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=900&q=80',
                'amenities' => [
                    'Glass Bay Window with Daybed',
                    'Free-Standing Bathtub & Walk-in Shower',
                    'Complimentary Breakfast Buffet',
                    'Evening Turndown Service with Artisanal Truffles',
                    'Bose Bluetooth Surround Sound System',
                    'Complimentary Garment Pressing (2 pcs/day)'
                ],
                'badge' => 'Bestseller'
            ],
            [
                'room_number' => 301,
                'name' => 'The Imperial Suite (Rooftop Level)',
                'type' => 'Suite',
                'category' => 'Ultra Luxury Haven',
                'price' => 7000,
                'original_price' => 9500,
                'available' => true,
                'rating' => 5.0,
                'capacity' => '4 Adults',
                'bed' => '2 Master Suites (King + King)',
                'view' => 'Unobstructed 180° Ocean Horizon',
                'size' => '950 sq ft / 88 m²',
                'image' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=80',
                'amenities' => [
                    'Private Hydrotherapy Jacuzzi on Open Terrace',
                    'Dedicated 24/7 White-Glove Butler Service',
                    'VIP Executive Club Lounge Access & High Tea',
                    'Complimentary Mercedes Limousine Airport Transfer',
                    'In-Suite Cocktail Bar & Wine Cellar Selection',
                    'Bang & Olufsen Acoustic System'
                ],
                'badge' => 'Royal Signature'
            ],
            [
                'room_number' => 302,
                'name' => 'The Presidential Suite (Penthouse Corner)',
                'type' => 'Suite',
                'category' => 'Presidential Penthouse',
                'price' => 7000,
                'original_price' => 9500,
                'available' => true,
                'rating' => 5.0,
                'capacity' => '4 Adults',
                'bed' => '2 Master Bedroom Suites',
                'view' => 'Dual Aspect Ocean & City Sunset',
                'size' => '1,100 sq ft / 102 m²',
                'image' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=900&q=80',
                'amenities' => [
                    'Expansive Dining Salon for 8 Guests',
                    'Private Steam Sauna & Rain Chamber',
                    'Complimentary Gourmet Dining in Aura Restaurant',
                    'Dedicated Butler & In-Suite AI Hospitality Node',
                    'VIP Priority Helicopter Pad Landing Option',
                    'Hermès Bath & Wellness Amenities'
                ],
                'badge' => 'Top Tier'
            ]
        ];

        $rooms = $this->withLiveAvailability($rooms);

        return view('booking', compact('rooms'));
    }

    /**
     * Store new booking reservation through the Python booking tool
     * (updates data/bookings.json).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'guest_name' => ['required', 'string', 'max:100'],
            'room_type' => ['required', 'string', 'max:50'],
            'room_number' => ['nullable', 'integer'],
            'check_in' => ['nullable', 'date'],
            'check_out' => ['nullable', 'date', 'after:check_in'],
            'nights' => ['nullable', 'integer', 'min:1', 'max:30'],
        ]);

        try {
            $booking = $this->ai->book(array_filter([
                'room_type' => $validated['room_type'],
                'guest_name' => $validated['guest_name'],
                'room_number' => $validated['room_number'] ?? null,
                'check_in' => $validated['check_in'] ?? null,
                'check_out' => $validated['check_out'] ?? null,
            ], fn ($value) => $value !== null));
        } catch (HotelAiException $e) {
            return back()->withInput()->withErrors(['booking' => $e->getMessage()]);
        }

        $nights = (int) ($validated['nights'] ?? 1);

        return redirect()->route('bookings.success', [
            'booking_id' => $booking['booking_id'],
            'guest_name' => $booking['customer'],
            'room_number' => $booking['room'],
            'room_type' => $booking['type'].' Room',
            'price' => number_format($booking['price'] * $nights),
            'check_in' => $booking['check_in'] ?? $validated['check_in'] ?? '—',
            'check_out' => $booking['check_out'] ?? $validated['check_out'] ?? '—',
            'nights' => $nights,
        ]);
    }

    /**
     * Mark rooms as available/booked using the Python API.
     * If the API is offline the page still renders with the default values.
     */
    protected function withLiveAvailability(array $rooms): array
    {
        try {
            $liveRooms = collect($this->ai->rooms())->keyBy('room');
        } catch (HotelAiException) {
            return $rooms;
        }

        return array_map(function (array $room) use ($liveRooms) {
            if ($live = $liveRooms->get($room['room_number'])) {
                $room['available'] = (bool) $live['available'];
                $room['price'] = $live['price'];
            }

            return $room;
        }, $rooms);
    }

    /**
     * Display booking success receipt.
     */
    public function success(Request $request)
    {
        $booking = [
            'booking_id' => $request->query('booking_id', 'SGH-2026-8942'),
            'guest_name' => $request->query('guest_name', 'Alexander Vance'),
            'room_number' => $request->query('room_number', '201'),
            'room_type' => $request->query('room_type', 'Deluxe Room (Ocean Panorama)'),
            'price' => $request->query('price', '12,000'),
            'status' => 'Confirmed & Guaranteed',
            'check_in' => $request->query('check_in', 'Oct 12, 2026 (2:00 PM)'),
            'check_out' => $request->query('check_out', 'Oct 15, 2026 (11:00 AM)'),
            'nights' => $request->query('nights', 3),
            'guests' => '2 Adults',
            'payment_status' => 'Paid via Luxury Express Pay (Direct Confirmation)',
            'hotel_phone' => '+91 (022) 800-SUNRISE',
            'hotel_address' => '104 Marine Promenade, Golden Bay'
        ];

        return view('booking-success', compact('booking'));
    }
}
