<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the Executive Hotel Operations & AI Receptionist Dashboard.
     */
    public function index()
    {
        // =====================================================================
        // TODO: Fetch booking data from database or Python API
        // e.g. Http::get(env('PYTHON_AI_API_URL') . '/admin/stats');
        // =====================================================================

        // Metric statistics matching data/bookings.json (Total 6 rooms)
        $stats = [
            'total_rooms' => 6,
            'booked_rooms' => 4,
            'available_rooms' => 2,
            'occupancy_rate' => 67, // %
            'revenue_today' => 37500, // ₹
            'revenue_month' => 485000, // ₹
            'ai_conversations_today' => 142,
            'ai_resolution_rate' => 94 // %
        ];

        // Active room status table
        $roomBookings = [
            [
                'room_number' => 101,
                'room_type' => 'Standard Room',
                'customer' => 'Marcus Chen',
                'check_in' => 'Oct 10, 2026',
                'check_out' => 'Oct 13, 2026',
                'status' => 'Occupied',
                'status_class' => 'badge-danger',
                'amount' => 7500,
                'channel' => 'AI Voice Receptionist'
            ],
            [
                'room_number' => 102,
                'room_type' => 'Standard Room',
                'customer' => 'Available for Booking',
                'check_in' => '—',
                'check_out' => '—',
                'status' => 'Available',
                'status_class' => 'badge-success',
                'amount' => 0,
                'channel' => 'Direct'
            ],
            [
                'room_number' => 201,
                'room_type' => 'Deluxe Room',
                'customer' => 'Alexander Vance',
                'check_in' => 'Oct 12, 2026',
                'check_out' => 'Oct 15, 2026',
                'status' => 'Reserved',
                'status_class' => 'badge-warning',
                'amount' => 12000,
                'channel' => 'Web Chat Concierge'
            ],
            [
                'room_number' => 202,
                'room_type' => 'Deluxe Room',
                'customer' => 'Dr. Sophia Al-Mansoor',
                'check_in' => 'Oct 09, 2026',
                'check_out' => 'Oct 14, 2026',
                'status' => 'Occupied',
                'status_class' => 'badge-danger',
                'amount' => 20000,
                'channel' => 'AI Voice Receptionist'
            ],
            [
                'room_number' => 301,
                'room_type' => 'Presidential Suite',
                'customer' => 'Lady Evelyn Harrington',
                'check_in' => 'Oct 10, 2026',
                'check_out' => 'Oct 16, 2026',
                'status' => 'Occupied',
                'status_class' => 'badge-danger',
                'amount' => 42000,
                'channel' => 'VIP Concierge'
            ],
            [
                'room_number' => 302,
                'room_type' => 'Presidential Suite',
                'customer' => 'Available for Booking',
                'check_in' => '—',
                'check_out' => '—',
                'status' => 'Available',
                'status_class' => 'badge-success',
                'amount' => 0,
                'channel' => 'Direct'
            ]
        ];

        // Recent AI receptionist voice interactions
        // =====================================================================
        // TODO: Connect Python AI API here to stream voice logs from main.py
        // =====================================================================
        $recentAiInteractions = [
            [
                'time' => '3 mins ago',
                'guest' => 'Room 202 (In-room AI)',
                'query' => 'Requested 2 extra eucalyptus towels and room service dinner menu.',
                'intent' => 'Room Service',
                'sentiment' => 'Positive (98%)',
                'voice_duration' => '18s'
            ],
            [
                'time' => '14 mins ago',
                'guest' => 'Web Visitor (+91 98201xxxxx)',
                'query' => 'Inquired about oceanfront deluxe room availability for Diwali weekend.',
                'intent' => 'Reservation Inquiry',
                'sentiment' => 'Interested',
                'voice_duration' => '42s'
            ],
            [
                'time' => '32 mins ago',
                'guest' => 'Room 301 (Suite Tablet)',
                'query' => 'Scheduled airport luxury Mercedes limousine transfer for 10:30 AM tomorrow.',
                'intent' => 'Concierge Logistics',
                'sentiment' => 'Delighted',
                'voice_duration' => '25s'
            ]
        ];

        return view('dashboard', compact('stats', 'roomBookings', 'recentAiInteractions'));
    }
}
