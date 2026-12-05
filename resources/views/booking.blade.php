@extends('layouts.app')

@section('title', 'Reserve Accommodations & Suites | Sunrise Grand Hotel AI')
@section('meta_description', 'Book luxury accommodations at Sunrise Grand Hotel AI. Standard Rooms, Deluxe Ocean Vistas, and Presidential Suites with instant automated verification.')

@section('content')

    <!-- Header Section -->
    <section class="py-5" style="background: linear-gradient(135deg, #0B132B 0%, #111C44 50%, #1E3A8A 100%);">
        <div class="container-xl py-4 text-center text-white">
            <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-1 rounded-pill" style="background: rgba(212, 175, 55, 0.15); border: 1px solid var(--color-border-gold);">
                <i class="fa-solid fa-crown text-gold"></i>
                <span class="small fw-bold text-white text-uppercase" style="letter-spacing: 0.1em; font-size: 0.75rem;">
                    Guaranteed Best Rate & Instant Confirmation
                </span>
            </div>
            <h1 class="display-4 fw-bold mb-3" style="font-family: var(--font-heading);">
                Accommodations & Suites
            </h1>
            <p class="lead text-white-50 mx-auto" style="max-width: 650px;">
                Choose your ideal luxury sanctuary. All bookings include high-speed Wi-Fi, valet parking, and 24/7 access to our AI voice concierge.
            </p>
        </div>
    </section>

    <!-- Booking errors returned by the Python booking API (e.g. room already taken) -->
    @if ($errors->any())
        <div class="container-xl mt-4">
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-0" role="alert">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        </div>
    @endif

    <!-- Search / Filter Sticky Bar -->
    <section class="py-4 border-bottom" style="background-color: var(--color-surface);">
        <div class="container-xl">
            <div class="luxury-card p-3 p-md-4 shadow-sm">
                <!-- ========================================================= -->
                <!-- TODO: Fetch booking data / Connect Python AI API here    -->
                <!-- ========================================================= -->
                <form id="filterRoomsForm" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted mb-1">Check-in Date</label>
                        <div class="input-group">
                            <span class="input-group-text bg-surface-subtle border-end-0"><i class="fa-solid fa-calendar-day text-gold"></i></span>
                            <input type="date" class="form-control border-start-0" value="2026-10-12">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted mb-1">Check-out Date</label>
                        <div class="input-group">
                            <span class="input-group-text bg-surface-subtle border-end-0"><i class="fa-solid fa-calendar-check text-gold"></i></span>
                            <input type="date" class="form-control border-start-0" value="2026-10-15">
                        </div>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted mb-1">Room Tier</label>
                        <select id="roomTierFilter" class="form-select">
                            <option value="all" selected>All Rooms (6)</option>
                            <option value="Standard">Standard (₹2,500)</option>
                            <option value="Deluxe">Deluxe (₹4,000)</option>
                            <option value="Suite">Presidential Suite (₹7,000)</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted mb-1">Guests</label>
                        <select class="form-select">
                            <option>1 Guest</option>
                            <option selected>2 Guests</option>
                            <option>3 Guests</option>
                            <option>4+ Guests (Suite)</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button type="button" class="btn-gold w-100 justify-content-center py-2" onclick="showToast('info', 'Inventory Refreshed', 'Displaying live room availability.')">
                            <i class="fa-solid fa-magnifying-glass"></i> Check Rates
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Room Catalog Grid -->
    <section class="py-5" style="background-color: var(--color-bg);">
        <div class="container-xl py-3">
            
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h3 class="mb-1" style="font-size: 1.5rem;">Available Accommodations ({{ count($rooms) }})</h3>
                    <div class="text-muted small">Live sync with room inventory and housekeeping system</div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="badge-gold">
                        <i class="fa-solid fa-bolt text-gold"></i> Direct Booking Privileges
                    </span>
                </div>
            </div>

            <!-- Grid of Available Rooms -->
            <div class="row g-4" id="roomsContainer">
                @foreach($rooms as $room)
                    <div class="col-lg-4 col-md-6 room-card-item" data-type="{{ $room['type'] }}">
                        @include('components.room-card', ['room' => $room])
                    </div>
                @endforeach
            </div>

            <!-- Voice Concierge Helper Banner -->
            <div class="mt-5 p-4 rounded-4 luxury-card" style="background: linear-gradient(135deg, rgba(15, 29, 56, 0.05) 0%, rgba(212, 175, 55, 0.08) 100%); border: 1.5px dashed var(--color-border-gold);">
                <div class="row align-items-center g-3">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <div class="audio-visualizer-wave">
                                <span></span><span></span><span></span><span></span><span></span>
                            </div>
                            <h4 class="mb-0 text-gold" style="font-size: 1.25rem;">Prefer Voice Booking?</h4>
                        </div>
                        <p class="text-muted small mb-0" style="line-height: 1.6;">
                            You can speak naturally to Aria to request specific room views, floor heights, adjoining family suites, or customized arrival amenities.
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <a href="{{ route('chat') }}" class="btn-gold">
                            <i class="fa-solid fa-microphone-lines"></i>
                            <span>Reserve via Voice Agent</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Interactive Reservation Modal -->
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
                
                <!-- ============================================================= -->
                <!-- TODO: Connect Python AI API here                             -->
                <!-- POST to route('bookings.store') to trigger confirmation      -->
                <!-- ============================================================= -->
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

                        <div>
                            <label class="form-label small fw-bold">Special Requests (Optional)</label>
                            <input type="text" name="special_requests" class="form-control" placeholder="e.g. High floor, extra pillows, early arrival">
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

@push('scripts')
<script>
    // Simple filter by room tier
    document.getElementById('roomTierFilter')?.addEventListener('change', function(e) {
        const selected = e.target.value;
        const cards = document.querySelectorAll('.room-card-item');
        cards.forEach(card => {
            if (selected === 'all' || card.getAttribute('data-type') === selected) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>
@endpush
