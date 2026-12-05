@extends('layouts.app')

@section('title', 'Sunrise Grand Hotel AI | 5-Star Luxury Voice Receptionist & Resort')
@section('meta_description', 'Welcome to Sunrise Grand Hotel AI. Experience unparalleled coastal luxury with our autonomous 24/7 AI Concierge and Voice Receptionist.')

@section('content')

    <!-- 1. Hero Section -->
    <section class="hero-luxury position-relative">
        <div class="hero-pattern"></div>
        <div class="container-xl py-5 position-relative z-1">
            <div class="row align-items-center g-5">
                
                <!-- Hero Left: Headline & AI Voice Concierge Action -->
                <div class="col-lg-7">
                    <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-1 rounded-pill" style="background: var(--color-gold-light); border: 1px solid var(--color-border-gold);">
                        <span class="d-inline-block rounded-circle bg-success" style="width: 8px; height: 8px;"></span>
                        <span class="small fw-bold text-gold text-uppercase" style="letter-spacing: 0.1em; font-size: 0.75rem;">
                            AI Voice Receptionist Online 24/7
                        </span>
                    </div>

                    <h1 class="display-3 fw-bold mb-3" style="font-family: var(--font-heading); line-height: 1.15;">
                        Where 5-Star Grandeur Meets <span class="text-gold-gradient">Voice Intelligence</span>
                    </h1>

                    <p class="lead text-muted mb-4" style="max-width: 600px; line-height: 1.7; font-size: 1.15rem;">
                        Welcome to <strong>Sunrise Grand Hotel</strong>. Seamlessly converse with our autonomous AI receptionist to reserve presidential suites, order chef-curated dining, or discover personalized coastal itineraries in real time.
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-3 mb-5">
                        <a href="{{ route('chat') }}" class="btn-gold" style="padding: 0.9rem 2rem; font-size: 1.05rem;">
                            <i class="fa-solid fa-microphone-lines"></i>
                            <span>Talk to AI Receptionist</span>
                        </a>

                        <a href="{{ route('bookings.index') }}" class="btn-gold-outline" style="padding: 0.85rem 1.85rem; font-size: 1rem;">
                            <i class="fa-solid fa-bed"></i>
                            <span>Explore Accommodations</span>
                        </a>
                    </div>

                    <!-- Trust Stats Bar -->
                    <div class="row g-4 pt-4 border-top" style="border-color: var(--color-border) !important;">
                        <div class="col-4">
                            <div class="fw-bold" style="font-size: 1.75rem; font-family: var(--font-heading); color: var(--color-gold);">
                                5-Star
                            </div>
                            <div class="small text-muted">Diamond Heritage</div>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold" style="font-size: 1.75rem; font-family: var(--font-heading); color: var(--color-gold);">
                                &lt; 400ms
                            </div>
                            <div class="small text-muted">AI Voice Response</div>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold" style="font-size: 1.75rem; font-family: var(--font-heading); color: var(--color-gold);">
                                100%
                            </div>
                            <div class="small text-muted">Autonomous Concierge</div>
                        </div>
                    </div>
                </div>

                <!-- Hero Right: Interactive Voice Agent Card Showcase -->
                <div class="col-lg-5">
                    <div class="luxury-card p-4 p-md-5 position-relative" style="background: linear-gradient(145deg, var(--color-surface) 0%, var(--color-surface-subtle) 100%); border: 1.5px solid var(--color-border-gold); box-shadow: var(--shadow-xl);">
                        
                        <!-- Top Agent Header -->
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="position-relative">
                                    <div style="width: 54px; height: 54px; border-radius: 50%; background: linear-gradient(135deg, #0B132B, #1E3A8A); display: flex; align-items: center; justify-content: center; border: 2px solid var(--color-gold);">
                                        <i class="fa-solid fa-headset text-gold" style="font-size: 1.35rem;"></i>
                                    </div>
                                    <span class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle" style="width: 14px; height: 14px;"></span>
                                </div>
                                <div>
                                    <h4 class="mb-0" style="font-size: 1.2rem;">Aria</h4>
                                    <div class="small text-muted">Senior AI Voice Receptionist</div>
                                </div>
                            </div>

                            <span class="badge-gold">
                                <i class="fa-solid fa-sparkles"></i> Live Audio
                            </span>
                        </div>

                        <!-- Realistic Simulated Voice Conversation Preview -->
                        <div class="p-3 rounded-3 mb-3" style="background-color: var(--color-surface); border: 1px solid var(--color-border);">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge-gold" style="font-size: 0.65rem;">Guest Voice Input</span>
                                <span class="small text-muted" style="font-size: 0.7rem;">Just now</span>
                            </div>
                            <div class="small fst-italic text-body">
                                "Hello Aria, do you have an oceanfront deluxe room available this weekend with breakfast included?"
                            </div>
                        </div>

                        <!-- AI Response with Frequency Audio Wave -->
                        <div class="p-3 rounded-3 mb-4" style="background: var(--color-surface); border-left: 3.5px solid var(--color-gold); border: 1px solid var(--color-border); border-left-color: var(--color-gold);">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="audio-visualizer-wave">
                                        <span></span><span></span><span></span><span></span><span></span>
                                    </div>
                                    <span class="small fw-bold text-gold">Aria Speaking</span>
                                </div>
                                <span class="small text-muted" style="font-size: 0.7rem;">Verified Policy</span>
                            </div>
                            <div class="small text-body" style="line-height: 1.5;">
                                "Certainly! We have Deluxe Room 201 with panoramic sunset view at ₹4,000/night. Complimentary buffet breakfast at Aura Restaurant is included."
                            </div>
                        </div>

                        <!-- Direct Voice Trigger Button -->
                        <a href="{{ route('chat') }}" class="btn-gold w-100 justify-content-center py-3 text-center">
                            <i class="fa-solid fa-microphone"></i>
                            <span>Start Voice Conversation Now</span>
                        </a>

                        <div class="text-center mt-3">
                            <span class="small text-muted" style="font-size: 0.78rem;">
                                <i class="fa-solid fa-lock text-gold me-1"></i> Powered by RAG & Low-Latency Voice Engine
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 2. Welcome Message Section -->
    <section class="py-5" style="background-color: var(--color-surface);">
        <div class="container-xl py-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-5 order-2 order-lg-1">
                    <div class="position-relative">
                        <div class="rounded-4 overflow-hidden shadow-lg" style="height: 440px;">
                            <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1000&q=80" 
                                 alt="Sunrise Grand Hotel Lobby" 
                                 class="w-100 h-100 object-fit-cover">
                        </div>
                        <div class="position-absolute bottom-0 start-0 m-4 p-3 rounded-3 bg-white text-dark shadow-lg d-none d-sm-block" style="border-left: 4px solid var(--color-gold); max-width: 260px;">
                            <div class="fw-bold small text-dark">Award of Excellence</div>
                            <div class="text-muted" style="font-size: 0.75rem;">World Luxury Hotel Awards 2025/2026 Winner</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7 order-1 order-lg-2">
                    <div class="d-inline-block small text-gold fw-bold text-uppercase mb-2" style="letter-spacing: 0.15em;">
                        General Manager's Welcome
                    </div>
                    <h2 class="display-6 fw-bold mb-3" style="font-family: var(--font-heading);">
                        Timeless Coastal Elegance, Elevated by Artificial Intelligence
                    </h2>
                    <p class="text-muted mb-3" style="line-height: 1.8;">
                        Nestled along Golden Bay's pristine shoreline, <strong>Sunrise Grand Hotel</strong> has redefined world-class hospitality for discerning travelers. Whether arriving for business summits or peaceful retreats, every guest encounters bespoke warmth.
                    </p>
                    <p class="text-muted mb-4" style="line-height: 1.8;">
                        With our new autonomous voice intelligence, waiting on hold for front-desk assistance is a thing of the past. From instant room bookings to room service dining orders, our AI receptionist ensures instant resolution in multiple languages, 24 hours a day.
                    </p>

                    <div class="d-flex align-items-center gap-4">
                        <div>
                            <div class="brand-text fw-bold text-gold" style="font-size: 1.25rem;">Sunrise Grand Executive Council</div>
                            <div class="small text-muted">Excellence in 5-Star Hospitality</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Key AI & Hotel Features Section -->
    <section class="py-5" style="background-color: var(--color-bg);">
        <div class="container-xl py-4">
            <div class="text-center mb-5" style="max-width: 680px; margin-inline: auto;">
                <div class="small text-gold fw-bold text-uppercase mb-2" style="letter-spacing: 0.15em;">
                    Next-Generation Guest Journey
                </div>
                <h2 class="display-6 fw-bold mb-3" style="font-family: var(--font-heading);">
                    Pioneering AI Capabilities Tailored for 5-Star Comfort
                </h2>
                <p class="text-muted">
                    Engineered to anticipate your every desire, our AI concierge blends real-time hotel data with natural conversation.
                </p>
            </div>

            <div class="row g-4">
                
                <!-- Feature 1 -->
                <div class="col-md-6 col-lg-3">
                    <div class="luxury-card p-4 h-100 text-center text-md-start">
                        <div style="width: 52px; height: 52px; border-radius: 14px; background: var(--color-gold-light); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1.25rem;">
                            <i class="fa-solid fa-microphone-lines text-gold" style="font-size: 1.4rem;"></i>
                        </div>
                        <h4 class="mb-2" style="font-size: 1.15rem;">Voice Receptionist</h4>
                        <p class="text-muted small mb-0" style="line-height: 1.6;">
                            Talk naturally through high-clarity voice recognition. Ask about checkout times, breakfast menus, or pool temperature.
                        </p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="col-md-6 col-lg-3">
                    <div class="luxury-card p-4 h-100 text-center text-md-start">
                        <div style="width: 52px; height: 52px; border-radius: 14px; background: var(--color-gold-light); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1.25rem;">
                            <i class="fa-solid fa-calendar-check text-gold" style="font-size: 1.4rem;"></i>
                        </div>
                        <h4 class="mb-2" style="font-size: 1.15rem;">Instant Reservation</h4>
                        <p class="text-muted small mb-0" style="line-height: 1.6;">
                            Select between Standard, Deluxe, and Presidential suites with guaranteed instant confirmation and contactless QR codes.
                        </p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="col-md-6 col-lg-3">
                    <div class="luxury-card p-4 h-100 text-center text-md-start">
                        <div style="width: 52px; height: 52px; border-radius: 14px; background: var(--color-gold-light); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1.25rem;">
                            <i class="fa-solid fa-brain text-gold" style="font-size: 1.4rem;"></i>
                        </div>
                        <h4 class="mb-2" style="font-size: 1.15rem;">RAG Knowledge</h4>
                        <p class="text-muted small mb-0" style="line-height: 1.6;">
                            Accurate responses verified directly against our comprehensive hotel compendium, dining hours, and resort policies.
                        </p>
                    </div>
                </div>

                <!-- Feature 4 -->
                <div class="col-md-6 col-lg-3">
                    <div class="luxury-card p-4 h-100 text-center text-md-start">
                        <div style="width: 52px; height: 52px; border-radius: 14px; background: var(--color-gold-light); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1.25rem;">
                            <i class="fa-solid fa-bell-concierge text-gold" style="font-size: 1.4rem;"></i>
                        </div>
                        <h4 class="mb-2" style="font-size: 1.15rem;">24/7 Butler Dispatch</h4>
                        <p class="text-muted small mb-0" style="line-height: 1.6;">
                            Request extra eucalyptus towels, late luggage pickup, or limousine airport transfers directly through chat.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 4. Featured Accommodations Showcase -->
    <section class="py-5" style="background-color: var(--color-surface);">
        <div class="container-xl py-4">
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-5 gap-3">
                <div>
                    <div class="small text-gold fw-bold text-uppercase mb-2" style="letter-spacing: 0.15em;">
                        Accommodations & Living
                    </div>
                    <h2 class="display-6 fw-bold mb-0" style="font-family: var(--font-heading);">
                        Sanctuaries of Tranquility & Refinement
                    </h2>
                </div>
                <a href="{{ route('bookings.index') }}" class="btn-gold-outline align-self-start align-self-md-auto">
                    <span>View All 6 Rooms</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="row g-4">
                @foreach($featuredRooms as $room)
                    <div class="col-lg-4 col-md-6">
                        @include('components.room-card', ['room' => $room])
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 5. Hotel Facilities Cards Section -->
    <section class="py-5" style="background-color: var(--color-bg);">
        <div class="container-xl py-4">
            <div class="text-center mb-5" style="max-width: 680px; margin-inline: auto;">
                <div class="small text-gold fw-bold text-uppercase mb-2" style="letter-spacing: 0.15em;">
                    World-Class Facilities
                </div>
                <h2 class="display-6 fw-bold mb-3" style="font-family: var(--font-heading);">
                    Curated Amenities for Every Sensation
                </h2>
                <p class="text-muted">
                    From sunset laps in the skyline infinity pool to 24-hour fitness and Michelin-caliber dining, every moment is crafted to perfection.
                </p>
            </div>

            <div class="row g-4">
                @foreach($facilities as $facility)
                    <div class="col-lg-4 col-md-6">
                        @include('components.facility-card', ['facility' => $facility])
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 6. Talk to AI Concierge Promotional Banner -->
    <section class="py-5" style="background: linear-gradient(135deg, #0B132B 0%, #111C44 50%, #1E3A8A 100%); position: relative; overflow: hidden;">
        <div class="container-xl py-4 position-relative z-1 text-center">
            <div style="max-width: 720px; margin-inline: auto;">
                <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-1 rounded-pill" style="background: rgba(212, 175, 55, 0.15); border: 1px solid var(--color-border-gold);">
                    <i class="fa-solid fa-crown text-gold"></i>
                    <span class="small fw-bold text-white text-uppercase" style="letter-spacing: 0.1em; font-size: 0.75rem;">
                        Instant Voice & Text Concierge
                    </span>
                </div>

                <h2 class="display-5 fw-bold text-white mb-3" style="font-family: var(--font-heading);">
                    Ready to Experience the Grand Standard?
                </h2>
                
                <p class="lead text-white-50 mb-4" style="line-height: 1.7;">
                    Ask questions about room availability, check-in policies, or restaurant bookings. Our AI receptionist Aria answers immediately with accurate hotel data.
                </p>

                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('chat') }}" class="btn-gold" style="padding: 0.9rem 2.2rem; font-size: 1.05rem;">
                        <i class="fa-solid fa-microphone-lines"></i>
                        <span>Talk to AI Receptionist Now</span>
                    </a>
                    <a href="{{ route('hotel-info') }}" class="btn-gold-outline" style="border-color: #FFFFFF; color: #FFFFFF !important; padding: 0.85rem 1.85rem;">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>Read Hotel Compendium</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal for Booking Quick Trigger (Reused across pages) -->
    <div class="modal fade" id="bookingReservationModal" tabindex="-1" aria-labelledby="bookingReservationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content luxury-card border-0">
                <div class="modal-header border-bottom p-4">
                    <div>
                        <h5 class="modal-title mb-1" id="bookingReservationModalLabel">Reserve Accommodation</h5>
                        <div id="modalDisplayRoom" class="small text-gold fw-bold">Room 201 • Deluxe Room</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <form action="{{ route('bookings.store') }}" method="POST">
                    @csrf
                    <input type="hidden" id="modalRoomNumber" name="room_number" value="201">
                    <input type="hidden" id="modalRoomType" name="room_type" value="Deluxe Room">
                    <input type="hidden" id="modalRoomPrice" name="price" value="4000">

                    <div class="modal-body p-4 d-flex flex-column gap-3">
                        <div class="p-3 rounded-3" style="background-color: var(--color-surface-subtle); border: 1px solid var(--color-border);">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-muted">Estimated Rate</span>
                                <span id="modalDisplayPrice" class="fw-bold text-gold" style="font-size: 1.2rem;">₹4,000 / night</span>
                            </div>
                        </div>

                        <div>
                            <label class="form-label small fw-bold">Guest Full Name</label>
                            <input type="text" name="guest_name" class="form-control" placeholder="e.g. Alexander Vance" value="Alexander Vance" required>
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small fw-bold">Check-In Date</label>
                                <input type="date" name="check_in" class="form-control" value="2026-10-12" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">Check-Out Date</label>
                                <input type="date" name="check_out" class="form-control" value="2026-10-15" required>
                            </div>
                        </div>

                        <div>
                            <label class="form-label small fw-bold">Number of Nights</label>
                            <select name="nights" class="form-select">
                                <option value="1">1 Night</option>
                                <option value="2">2 Nights</option>
                                <option value="3" selected>3 Nights</option>
                                <option value="5">5 Nights</option>
                                <option value="7">7 Nights</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer border-top p-3 d-flex justify-content-between">
                        <button type="button" class="btn btn-luxury-dark" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-gold">
                            <i class="fa-solid fa-check"></i> Confirm Reservation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
