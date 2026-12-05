<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Small HTTP client for the Python FastAPI backend.
 *
 * Every controller and API route talks to Python through this one class, so the
 * base URL, timeouts and error handling live in a single place.
 */
class HotelAiClient
{
    protected string $baseUrl;

    protected int $timeout;

    public function __construct(?string $baseUrl = null, ?int $timeout = null)
    {
        $this->baseUrl = rtrim($baseUrl ?? config('services.hotel_ai.url', 'http://127.0.0.1:8001'), '/');
        $this->timeout = $timeout ?? (int) config('services.hotel_ai.timeout', 30);
    }

    /** Send a guest message. Returns response, session_id, booking, sources, fallback. */
    public function chat(string $message, ?string $sessionId = null): array
    {
        return $this->send('post', '/chat', array_filter([
            'message' => $message,
            'session_id' => $sessionId,
        ]));
    }

    /** All rooms, or only the free ones. */
    public function rooms(bool $availableOnly = false): array
    {
        return $this->send('get', '/rooms', ['available_only' => $availableOnly ? 'true' : 'false'])['rooms'] ?? [];
    }

    /** Book a room. $data: room_type, guest_name, room_number?, check_in?, check_out? */
    public function book(array $data): array
    {
        return $this->send('post', '/book', $data);
    }

    /** Currently booked rooms with guest details. */
    public function bookings(): array
    {
        return $this->send('get', '/bookings')['bookings'] ?? [];
    }

    public function cancel(int $roomNumber): array
    {
        return $this->send('delete', "/bookings/{$roomNumber}");
    }

    protected function http(): PendingRequest
    {
        return Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->connectTimeout(5)
            ->timeout($this->timeout);
    }

    protected function send(string $method, string $uri, array $data = []): array
    {
        try {
            $response = $this->http()->{$method}($uri, $data);
        } catch (ConnectionException $e) {
            Log::error('Hotel AI backend unreachable', ['url' => $this->baseUrl.$uri, 'error' => $e->getMessage()]);

            throw new HotelAiException(
                'Our AI receptionist is offline right now. Please try again in a moment.',
                503,
                $e
            );
        }

        if ($response->failed()) {
            $detail = $response->json('detail');

            // FastAPI validation errors come back as a list of {msg, loc, ...}.
            if (is_array($detail)) {
                $detail = $detail[0]['msg'] ?? 'Invalid request.';
            }

            Log::warning('Hotel AI backend returned an error', [
                'url' => $this->baseUrl.$uri,
                'status' => $response->status(),
                'detail' => $detail,
            ]);

            throw new HotelAiException($detail ?: 'The AI service returned an error.', $response->status());
        }

        return $response->json() ?? [];
    }
}
