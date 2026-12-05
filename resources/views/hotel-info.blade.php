@extends('layouts.app')

@section('title', 'Hotel Information & Amenities Compendium | Sunrise Grand Hotel AI')
@section('meta_description', 'Comprehensive hotel information for Sunrise Grand Hotel AI: Check-in/out hours, complimentary WiFi, Aura dining schedule, breakfast buffet, 24/7 fitness club, rooftop infinity pool, and valet parking.')

@section('content')

    <!-- Header Banner -->
    <section class="py-5" style="background: linear-gradient(135deg, #0B132B 0%, #111C44 50%, #1E3A8A 100%);">
        <div class="container-xl py-4 text-center text-white">
            <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-1 rounded-pill" style="background: rgba(212, 175, 55, 0.15); border: 1px solid var(--color-border-gold);">
                <i class="fa-solid fa-crown text-gold"></i>
                <span class="small fw-bold text-white text-uppercase" style="letter-spacing: 0.1em; font-size: 0.75rem;">
                    Official Guest Directory & Compendium
                </span>
            </div>
            <h1 class="display-4 fw-bold mb-3" style="font-family: var(--font-heading);">
                Hotel Information & Policies
            </h1>
            <p class="lead text-white-50 mx-auto" style="max-width: 650px;">
                Verified details regarding guest services, dining timings, wellness facilities, and digital amenities.
            </p>
        </div>
    </section>

    <!-- Main Content Grid -->
    <section class="py-5" style="background-color: var(--color-bg);">
        <div class="container-xl py-2">
            <div class="row g-4">
                
                <!-- Left Main Content Column -->
                <div class="col-lg-8">
                    <div class="d-flex flex-column gap-4">
                        
                        <!-- 1. Check-In & Check-Out Policy Card -->
                        <div id="check-in-out" class="luxury-card p-4 p-md-5">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div style="width: 48px; height: 48px; border-radius: 12px; background: var(--color-gold-light); display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-clock text-gold" style="font-size: 1.3rem;"></i>
                                </div>
                                <div>
                                    <h3 class="mb-0" style="font-size: 1.4rem;">Check-in & Check-out</h3>
                                    <div class="text-muted small">Arrival, Departure & Baggage Protocol</div>
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <div class="p-3 rounded-3 border" style="background: var(--color-surface-subtle); border-color: var(--color-border);">
                                        <div class="small text-muted fw-bold text-uppercase">Check-in Time</div>
                                        <div class="fw-bold text-gold mt-1" style="font-size: 1.8rem; font-family: var(--font-heading);">
                                            {{ $hotelInfo['check_in'] }}
                                        </div>
                                        <p class="small text-muted mb-0 mt-1">
                                            Early check-in begins from 10:00 AM upon advance notification, subject to suite readiness.
                                        </p>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-3 rounded-3 border" style="background: var(--color-surface-subtle); border-color: var(--color-border);">
                                        <div class="small text-muted fw-bold text-uppercase">Check-out Time</div>
                                        <div class="fw-bold text-gold mt-1" style="font-size: 1.8rem; font-family: var(--font-heading);">
                                            {{ $hotelInfo['check_out'] }}
                                        </div>
                                        <p class="small text-muted mb-0 mt-1">
                                            Late check-out up to 1:00 PM is complimentary for Deluxe and Presidential Suite guests.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="small text-muted" style="line-height: 1.6;">
                                <i class="fa-solid fa-circle-check text-gold me-2"></i> Express contactless keycard pickup available at the AI Receptionist Kiosk in the main lobby.
                            </div>
                        </div>

                        <!-- 2. High-Speed Wi-Fi Card -->
                        <div id="wifi" class="luxury-card p-4 p-md-5">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div style="width: 48px; height: 48px; border-radius: 12px; background: var(--color-gold-light); display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-wifi text-gold" style="font-size: 1.3rem;"></i>
                                </div>
                                <div>
                                    <h3 class="mb-0" style="font-size: 1.4rem;">Complimentary High-Speed Wi-Fi</h3>
                                    <div class="text-muted small">500 Mbps Dedicated Fiber Throughout the Resort</div>
                                </div>
                            </div>

                            <div class="p-3 rounded-3 mb-3" style="background: var(--color-surface-subtle); border: 1px solid var(--color-border);">
                                <div class="row align-items-center g-3">
                                    <div class="col-sm-6">
                                        <div class="small text-muted">Network Name (SSID)</div>
                                        <div class="fw-bold text-body" style="font-size: 1.1rem;">
                                            {{ $hotelInfo['wifi']['network'] }}
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="small text-muted">Security & Password</div>
                                        <div class="badge-success">
                                            No Password Required (WPA3 Enterprise)
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <p class="text-muted small mb-0" style="line-height: 1.7;">
                                Free Wi-Fi is available throughout the hotel, including guest rooms, Aura Restaurant, the poolside deck, conference suites, and gardens. Supports seamless 4K video conferencing, low-latency gaming, and virtual streaming.
                            </p>
                        </div>

                        <!-- 3. Restaurant & Breakfast Dining Card -->
                        <div id="restaurant" class="luxury-card p-4 p-md-5">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div style="width: 48px; height: 48px; border-radius: 12px; background: var(--color-gold-light); display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-utensils text-gold" style="font-size: 1.3rem;"></i>
                                </div>
                                <div>
                                    <h3 class="mb-0" style="font-size: 1.4rem;">Restaurant & Breakfast</h3>
                                    <div class="text-muted small">Aura Dining & The Imperial Morning Buffet</div>
                                </div>
                            </div>

                            <div class="row g-4 mb-3">
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 border h-100" style="background: var(--color-surface-subtle); border-color: var(--color-border);">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <i class="fa-solid fa-mug-saucer text-gold"></i>
                                            <span class="fw-bold text-body">The Breakfast Buffet</span>
                                        </div>
                                        <div class="text-gold fw-bold mb-2" style="font-size: 1.15rem;">
                                            {{ $hotelInfo['breakfast']['hours'] }}
                                        </div>
                                        <p class="small text-muted mb-0">
                                            Breakfast is served from 7:00 AM to 10:00 AM. Featuring artisanal croissants, farm-fresh egg station, organic superfood bowls, and cold-pressed juices.
                                        </p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 border h-100" style="background: var(--color-surface-subtle); border-color: var(--color-border);">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <i class="fa-solid fa-champagne-glasses text-gold"></i>
                                            <span class="fw-bold text-body">Aura All-Day Dining</span>
                                        </div>
                                        <div class="text-gold fw-bold mb-2" style="font-size: 1.15rem;">
                                            {{ $hotelInfo['restaurant']['hours'] }}
                                        </div>
                                        <p class="small text-muted mb-0">
                                            Open daily from 7:00 AM to 10:00 PM. World cuisine inspired by Michelin-star culinary artistry, accompanied by our master sommelier cellar.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                                <span class="small text-muted">In-Room Dining: 24/7 Butler Service Available</span>
                                <a href="{{ route('chat') }}" class="btn-gold" style="padding: 0.4rem 1rem; font-size: 0.85rem;">
                                    <i class="fa-solid fa-headset"></i> Reserve Table via AI
                                </a>
                            </div>
                        </div>

                        <!-- 4. Swimming Pool Card -->
                        <div id="pool" class="luxury-card p-4 p-md-5">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div style="width: 48px; height: 48px; border-radius: 12px; background: var(--color-gold-light); display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-water-ladder text-gold" style="font-size: 1.3rem;"></i>
                                </div>
                                <div>
                                    <h3 class="mb-0" style="font-size: 1.4rem;">Rooftop Swimming Pool</h3>
                                    <div class="text-muted small">Heated Skyline Infinity Pool</div>
                                </div>
                            </div>

                            <div class="p-3 rounded-3 mb-3" style="background: var(--color-surface-subtle); border: 1px solid var(--color-border);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <div class="small text-muted">Operating Hours</div>
                                        <div class="fw-bold text-gold" style="font-size: 1.25rem;">
                                            {{ $hotelInfo['pool']['hours'] }}
                                        </div>
                                    </div>
                                    <span class="badge-gold">Heated 28°C Year-Round</span>
                                </div>
                            </div>

                            <p class="text-muted small mb-0" style="line-height: 1.7;">
                                Swimming pool is open from 6:00 AM to 9:00 PM. Features private luxury cabanas, towel concierge, chilled face spritzers, and refreshing poolside cocktails.
                            </p>
                        </div>

                        <!-- 5. Gym & Fitness Card -->
                        <div id="gym" class="luxury-card p-4 p-md-5">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div style="width: 48px; height: 48px; border-radius: 12px; background: var(--color-gold-light); display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-dumbbell text-gold" style="font-size: 1.3rem;"></i>
                                </div>
                                <div>
                                    <h3 class="mb-0" style="font-size: 1.4rem;">Fitness Center</h3>
                                    <div class="text-muted small">TechnoGym Performance Facility</div>
                                </div>
                            </div>

                            <div class="p-3 rounded-3 mb-3" style="background: var(--color-surface-subtle); border: 1px solid var(--color-border);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <div class="small text-muted">Operating Schedule</div>
                                        <div class="fw-bold text-gold" style="font-size: 1.25rem;">
                                            {{ $hotelInfo['gym']['hours'] }}
                                        </div>
                                    </div>
                                    <span class="badge-success">Accessible via Keycard</span>
                                </div>
                            </div>

                            <p class="text-muted small mb-0" style="line-height: 1.7;">
                                Open 24 hours. Fully equipped with premium cardio stations with virtual interactive trails, free dumbbells up to 40kg, functional fitness rig, and complimentary chilled eucalyptus towels.
                            </p>
                        </div>

                        <!-- 6. Parking & Valet Card -->
                        <div id="parking" class="luxury-card p-4 p-md-5">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div style="width: 48px; height: 48px; border-radius: 12px; background: var(--color-gold-light); display: flex; align-items: center; justify-content: center;">
                                    <i class="fa-solid fa-car-side text-gold" style="font-size: 1.3rem;"></i>
                                </div>
                                <div>
                                    <h3 class="mb-0" style="font-size: 1.4rem;">Parking & Transportation</h3>
                                    <div class="text-muted small">Valet Service & Universal Supercharging</div>
                                </div>
                            </div>

                            <div class="p-3 rounded-3 mb-3" style="background: var(--color-surface-subtle); border: 1px solid var(--color-border);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <div class="small text-muted">Guest Valet Parking</div>
                                        <div class="fw-bold text-body" style="font-size: 1.15rem;">
                                            Free parking is available for all guests.
                                        </div>
                                    </div>
                                    <span class="badge-gold">24/7 Security Patrol</span>
                                </div>
                            </div>

                            <p class="text-muted small mb-0" style="line-height: 1.7;">
                                Free valet parking is provided 24 hours daily. Includes 6 Tesla Supercharger stalls, covered surveillance bay, and private chauffeur transfers upon reservation.
                            </p>
                        </div>

                    </div>
                </div>

                <!-- Right Sticky Concierge & Contact Information Card -->
                <div class="col-lg-4">
                    <div class="position-sticky" style="top: 85px;">
                        
                        <!-- Contact Information Card -->
                        <div class="luxury-card p-4 mb-4" style="border: 1.5px solid var(--color-border-gold);">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <i class="fa-solid fa-compass text-gold"></i>
                                <h4 class="mb-0" style="font-size: 1.25rem;">Contact Information</h4>
                            </div>

                            <div class="d-flex flex-column gap-3 small mb-4">
                                <div class="d-flex align-items-start gap-3">
                                    <i class="fa-solid fa-hotel text-gold mt-1"></i>
                                    <div>
                                        <strong class="text-body d-block">{{ $hotelInfo['name'] }}</strong>
                                        <span class="text-muted">{{ $hotelInfo['rating'] }}</span>
                                    </div>
                                </div>

                                <div class="d-flex align-items-start gap-3">
                                    <i class="fa-solid fa-location-dot text-gold mt-1"></i>
                                    <div>
                                        <strong class="text-body d-block">Resort Address</strong>
                                        <span class="text-muted">{{ $hotelInfo['address'] }}</span>
                                    </div>
                                </div>

                                <div class="d-flex align-items-start gap-3">
                                    <i class="fa-solid fa-phone text-gold mt-1"></i>
                                    <div>
                                        <strong class="text-body d-block">Telephone (Direct Front Desk)</strong>
                                        <a href="tel:+910228007867" class="text-gold fw-bold">{{ $hotelInfo['phone'] }}</a>
                                    </div>
                                </div>

                                <div class="d-flex align-items-start gap-3">
                                    <i class="fa-solid fa-envelope text-gold mt-1"></i>
                                    <div>
                                        <strong class="text-body d-block">Concierge Email</strong>
                                        <a href="mailto:{{ $hotelInfo['email'] }}" class="text-gold">{{ $hotelInfo['email'] }}</a>
                                    </div>
                                </div>
                            </div>

                            <div class="p-3 rounded-3 mb-4" style="background: var(--color-surface-subtle); border: 1px solid var(--color-border);">
                                <div class="small fw-bold text-body mb-1">
                                    <i class="fa-solid fa-robot text-gold me-1"></i> AI Voice Receptionist
                                </div>
                                <p class="text-muted mb-0" style="font-size: 0.78rem;">
                                    {{ $hotelInfo['front_desk'] }}
                                </p>
                            </div>

                            <a href="{{ route('chat') }}" class="btn-gold w-100 justify-content-center py-2">
                                <i class="fa-solid fa-microphone-lines"></i>
                                <span>Speak with Aria Concierge</span>
                            </a>
                        </div>

                        <!-- Quick Policy Navigation Card -->
                        <div class="luxury-card p-4">
                            <h5 class="mb-3" style="font-size: 1.1rem;">Quick Navigation</h5>
                            <div class="d-flex flex-column gap-2 small">
                                <a href="#check-in-out" class="p-2 rounded-2 text-body d-flex justify-content-between align-items-center" style="background: var(--color-surface-subtle);">
                                    <span><i class="fa-solid fa-clock text-gold me-2"></i> Check-in & Check-out</span>
                                    <i class="fa-solid fa-chevron-right text-muted" style="font-size: 0.7rem;"></i>
                                </a>
                                <a href="#wifi" class="p-2 rounded-2 text-body d-flex justify-content-between align-items-center" style="background: var(--color-surface-subtle);">
                                    <span><i class="fa-solid fa-wifi text-gold me-2"></i> High-Speed Wi-Fi</span>
                                    <i class="fa-solid fa-chevron-right text-muted" style="font-size: 0.7rem;"></i>
                                </a>
                                <a href="#restaurant" class="p-2 rounded-2 text-body d-flex justify-content-between align-items-center" style="background: var(--color-surface-subtle);">
                                    <span><i class="fa-solid fa-utensils text-gold me-2"></i> Aura Restaurant</span>
                                    <i class="fa-solid fa-chevron-right text-muted" style="font-size: 0.7rem;"></i>
                                </a>
                                <a href="#pool" class="p-2 rounded-2 text-body d-flex justify-content-between align-items-center" style="background: var(--color-surface-subtle);">
                                    <span><i class="fa-solid fa-water-ladder text-gold me-2"></i> Infinity Pool</span>
                                    <i class="fa-solid fa-chevron-right text-muted" style="font-size: 0.7rem;"></i>
                                </a>
                                <a href="#gym" class="p-2 rounded-2 text-body d-flex justify-content-between align-items-center" style="background: var(--color-surface-subtle);">
                                    <span><i class="fa-solid fa-dumbbell text-gold me-2"></i> 24/7 Fitness Center</span>
                                    <i class="fa-solid fa-chevron-right text-muted" style="font-size: 0.7rem;"></i>
                                </a>
                                <a href="#parking" class="p-2 rounded-2 text-body d-flex justify-content-between align-items-center" style="background: var(--color-surface-subtle);">
                                    <span><i class="fa-solid fa-car-side text-gold me-2"></i> Free Valet Parking</span>
                                    <i class="fa-solid fa-chevron-right text-muted" style="font-size: 0.7rem;"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
