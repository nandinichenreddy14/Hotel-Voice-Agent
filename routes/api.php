<?php

use App\Services\HotelAiClient;
use App\Services\HotelAiException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Sunrise Grand Hotel AI
|--------------------------------------------------------------------------
| JSON endpoints (prefixed with /api) that proxy to the Python FastAPI
| backend through App\Services\HotelAiClient.
|
*/

// Turn backend failures into clean JSON errors for every route below.
$proxy = function (callable $call) {
    try {
        return response()->json(['status' => 'success'] + $call(app(HotelAiClient::class)));
    } catch (HotelAiException $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()], $e->status());
    }
};

// Chat with the AI receptionist (RAG + Gemini + booking tool)
Route::post('/ai/chat', function (Request $request) use ($proxy) {
    $data = $request->validate([
        'message' => ['required', 'string', 'max:1000'],
        'session_id' => ['nullable', 'string', 'max:64'],
    ]);

    return $proxy(fn (HotelAiClient $ai) => $ai->chat($data['message'], $data['session_id'] ?? null));
});

// Rooms that can be booked right now (from data/bookings.json)
Route::get('/rooms/available', function () use ($proxy) {
    return $proxy(fn (HotelAiClient $ai) => ['rooms' => $ai->rooms(availableOnly: true)]);
});

// Book a room
Route::post('/rooms/book', function (Request $request) use ($proxy) {
    $data = $request->validate([
        'room_type' => ['required', 'string', 'max:50'],
        'guest_name' => ['required', 'string', 'max:100'],
        'room_number' => ['nullable', 'integer'],
        'check_in' => ['nullable', 'date'],
        'check_out' => ['nullable', 'date', 'after:check_in'],
    ]);

    return $proxy(fn (HotelAiClient $ai) => ['booking' => $ai->book(array_filter($data, fn ($v) => $v !== null))]);
});

// Current bookings
Route::get('/bookings', function () use ($proxy) {
    return $proxy(fn (HotelAiClient $ai) => ['bookings' => $ai->bookings()]);
});
