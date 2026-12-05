<?php

namespace App\Http\Controllers;

use App\Services\HotelAiClient;
use App\Services\HotelAiException;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function __construct(protected HotelAiClient $ai)
    {
    }

    /**
     * Display the ChatGPT-inspired AI Receptionist voice & text interface.
     */
    public function index()
    {
        // Recent booking history for the sidebar: live from the Python API,
        // falling back to the sample data below if the API is offline.
        $bookingHistory = $this->liveBookingHistory() ?? [
            [
                'id' => 'SGH-8942',
                'room' => '201',
                'type' => 'Deluxe Room',
                'guest' => 'Alexander Vance',
                'dates' => 'Oct 12 – Oct 15, 2026',
                'status' => 'Confirmed',
                'badge_class' => 'badge-success'
            ],
            [
                'id' => 'SGH-7719',
                'room' => '301',
                'type' => 'Presidential Suite',
                'guest' => 'Lady Evelyn Harrington',
                'dates' => 'Nov 02 – Nov 05, 2026',
                'status' => 'Guaranteed',
                'badge_class' => 'badge-gold'
            ],
            [
                'id' => 'SGH-6540',
                'room' => '102',
                'type' => 'Standard Room',
                'guest' => 'Marcus Chen',
                'dates' => 'Sep 28 – Sep 30, 2026',
                'status' => 'Completed',
                'badge_class' => 'badge-secondary'
            ]
        ];

        // Quick suggestion prompt chips
        $quickPrompts = [
            [
                'title' => 'Check-in Policy',
                'text' => 'What time is check-in and check-out?'
            ],
            [
                'title' => 'Available Suites',
                'text' => 'Are there any deluxe rooms or suites available this weekend?'
            ],
            [
                'title' => 'Dining & Breakfast',
                'text' => 'What time is breakfast served at Aura Restaurant?'
            ],
            [
                'title' => 'Amenities & Pool',
                'text' => 'Is the rooftop swimming pool and gym open right now?'
            ]
        ];

        // Seeded conversation to show rich interactive ChatGPT-like message state
        $initialMessages = [
            [
                'sender' => 'ai',
                'time' => '10:00 AM',
                'text' => "Good morning and a warm welcome to **Sunrise Grand Hotel**. I am **Aria**, your personal AI Concierge and Voice Receptionist.\n\nWhether you need to reserve a luxury suite, inquire about our Michelin-inspired dining, or schedule airport transfers, I am at your service. How may I assist you today?"
            ]
        ];

        return view('chat', compact('bookingHistory', 'quickPrompts', 'initialMessages'));
    }

    /**
     * Handle an incoming chat message: forward it to the FastAPI backend
     * (RAG + Gemini + booking tool) and return the AI reply as JSON.
     */
    public function message(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'session_id' => ['nullable', 'string', 'max:64'],
        ]);

        try {
            $result = $this->ai->chat($validated['message'], $validated['session_id'] ?? null);
        } catch (HotelAiException $e) {
            return response()->json([
                'status' => 'error',
                'sender' => 'ai',
                'reply' => $e->getMessage(),
            ], $e->status());
        }

        return response()->json([
            'status' => 'success',
            'sender' => 'ai',
            'reply' => $result['response'] ?? '',
            'session_id' => $result['session_id'] ?? null,
            'booking' => $result['booking'] ?? null,   // set when this message created a booking
            'sources' => $result['sources'] ?? [],
            'fallback' => $result['fallback'] ?? false,
            'audio_url' => null, // Optional TTS audio response URL
        ]);
    }

    /**
     * Booked rooms from the Python API in the sidebar's format, or null if offline.
     */
    protected function liveBookingHistory(): ?array
    {
        try {
            $bookings = $this->ai->bookings();
        } catch (HotelAiException) {
            return null;
        }

        return array_map(fn (array $b) => [
            'id' => $b['booking_id'] ?? '—',
            'room' => (string) $b['room'],
            'type' => $b['type'].' Room',
            'guest' => $b['customer'] ?? 'Guest',
            'dates' => ($b['check_in'] ?? null) ? $b['check_in'].' – '.($b['check_out'] ?? '') : 'Dates not set',
            'status' => 'Confirmed',
            'badge_class' => 'badge-success',
        ], $bookings);
    }
}
