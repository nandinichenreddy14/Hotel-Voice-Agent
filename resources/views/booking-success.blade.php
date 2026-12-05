@extends('layouts.app')

@section('title', 'Booking Confirmed | Sunrise Grand Hotel AI')
@section('meta_description', 'Your reservation at Sunrise Grand Hotel AI has been confirmed. View your booking ID, room assignment, contactless check-in QR code, and downloadable receipt.')

@section('content')

    <section class="py-5" style="background-color: var(--color-bg); min-height: 80vh;">
        <div class="container-xl py-3">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    
                    <!-- Confirmation Card -->
                    <div class="luxury-card overflow-hidden shadow-lg border-0">
                        
                        <!-- Top Success Banner -->
                        <div class="p-4 p-md-5 text-center text-white position-relative" style="background: linear-gradient(135deg, #0B132B 0%, #111C44 50%, #1E3A8A 100%);">
                            <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 72px; height: 72px; background: rgba(212, 175, 55, 0.2); border: 2px solid var(--color-gold);">
                                <i class="fa-solid fa-check text-gold" style="font-size: 2rem;"></i>
                            </div>

                            <div class="d-inline-block small text-gold fw-bold text-uppercase mb-2 d-block" style="letter-spacing: 0.15em;">
                                Guaranteed Reservation
                            </div>

                            <h1 class="display-6 fw-bold mb-2" style="font-family: var(--font-heading);">
                                Booking Successful!
                            </h1>

                            <p class="text-white-50 mb-0" style="font-size: 1.05rem;">
                                We look forward to welcoming you to <strong>Sunrise Grand Hotel</strong>. A confirmation copy has been registered in the concierge system.
                            </p>
                        </div>

                        <!-- Card Body: Details & QR Code -->
                        <div class="p-4 p-md-5" style="background-color: var(--color-surface);">
                            
                            <!-- Key Identifiers Strip -->
                            <div class="p-3 rounded-3 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3" style="background: var(--color-surface-subtle); border: 1px solid var(--color-border);">
                                <div>
                                    <span class="text-muted small text-uppercase fw-bold d-block">Booking Reference ID</span>
                                    <span class="fw-bold text-gold" style="font-size: 1.35rem; font-family: var(--font-brand); letter-spacing: 0.05em;">
                                        {{ $booking['booking_id'] }}
                                    </span>
                                </div>
                                <div class="text-md-end">
                                    <span class="badge-success">
                                        <i class="fa-solid fa-circle-check"></i> {{ $booking['status'] }}
                                    </span>
                                </div>
                            </div>

                            <div class="row g-4 align-items-center mb-4">
                                
                                <!-- Left Column: Guest & Room Details -->
                                <div class="col-md-7">
                                    <div class="d-flex flex-column gap-3">
                                        
                                        <div class="pb-3 border-bottom">
                                            <span class="text-muted small d-block">Customer / Guest Name</span>
                                            <span class="fw-bold text-body" style="font-size: 1.2rem;">
                                                <i class="fa-solid fa-user-tie text-gold me-2"></i>{{ $booking['guest_name'] }}
                                            </span>
                                        </div>

                                        <div class="pb-3 border-bottom">
                                            <span class="text-muted small d-block">Assigned Accommodation</span>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="fw-bold text-gold" style="font-size: 1.25rem;">
                                                    Room {{ $booking['room_number'] }}
                                                </span>
                                                <span class="text-muted">•</span>
                                                <span class="fw-semibold text-body">{{ $booking['room_type'] }}</span>
                                            </div>
                                        </div>

                                        <div class="pb-3 border-bottom">
                                            <span class="text-muted small d-block">Stay Schedule</span>
                                            <div class="small text-body mt-1">
                                                <div><i class="fa-solid fa-calendar-day text-gold me-2"></i><strong>Check-In:</strong> {{ $booking['check_in'] }}</div>
                                                <div class="mt-1"><i class="fa-solid fa-calendar-check text-gold me-2"></i><strong>Check-Out:</strong> {{ $booking['check_out'] }}</div>
                                            </div>
                                        </div>

                                        <div>
                                            <span class="text-muted small d-block">Total Rate (All Inclusive)</span>
                                            <div class="fw-bold text-gold" style="font-size: 1.7rem; font-family: var(--font-heading);">
                                                ₹{{ is_numeric($booking['price']) ? number_format($booking['price']) : $booking['price'] }}
                                            </div>
                                            <span class="small text-muted">Includes complimentary breakfast, Wi-Fi, and valet parking.</span>
                                        </div>

                                    </div>
                                </div>

                                <!-- Right Column: Digital QR Code Placeholder for Kiosk -->
                                <div class="col-md-5 text-center">
                                    <div class="p-4 rounded-4 border d-inline-block text-center" style="background: var(--color-surface-subtle); border-color: var(--color-border); max-width: 240px;">
                                        
                                        <!-- Realistic SVG QR Code Placeholder -->
                                        <div class="bg-white p-3 rounded-3 shadow-sm mx-auto mb-3" style="width: 170px; height: 170px; display: flex; align-items: center; justify-content: center;">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" width="100%" height="100%">
                                                <!-- Outer Finder Patterns -->
                                                <rect width="100" height="100" fill="#ffffff"/>
                                                <!-- Top Left Finder -->
                                                <rect x="5" y="5" width="28" height="28" fill="#0B132B"/>
                                                <rect x="9" y="9" width="20" height="20" fill="#ffffff"/>
                                                <rect x="13" y="13" width="12" height="12" fill="#D4AF37"/>
                                                <!-- Top Right Finder -->
                                                <rect x="67" y="5" width="28" height="28" fill="#0B132B"/>
                                                <rect x="71" y="9" width="20" height="20" fill="#ffffff"/>
                                                <rect x="75" y="13" width="12" height="12" fill="#D4AF37"/>
                                                <!-- Bottom Left Finder -->
                                                <rect x="5" y="67" width="28" height="28" fill="#0B132B"/>
                                                <rect x="9" y="71" width="20" height="20" fill="#ffffff"/>
                                                <rect x="13" y="75" width="12" height="12" fill="#D4AF37"/>
                                                <!-- Data Matrix Pixels -->
                                                <rect x="38" y="10" width="6" height="6" fill="#0B132B"/>
                                                <rect x="50" y="10" width="6" height="6" fill="#0B132B"/>
                                                <rect x="42" y="22" width="6" height="6" fill="#D4AF37"/>
                                                <rect x="54" y="24" width="6" height="6" fill="#0B132B"/>
                                                <rect x="10" y="42" width="6" height="6" fill="#0B132B"/>
                                                <rect x="22" y="44" width="6" height="6" fill="#0B132B"/>
                                                <rect x="38" y="40" width="8" height="8" fill="#D4AF37"/>
                                                <rect x="52" y="42" width="6" height="6" fill="#0B132B"/>
                                                <rect x="68" y="42" width="6" height="6" fill="#0B132B"/>
                                                <rect x="80" y="44" width="6" height="6" fill="#0B132B"/>
                                                <rect x="40" y="58" width="6" height="6" fill="#0B132B"/>
                                                <rect x="52" y="60" width="6" height="6" fill="#D4AF37"/>
                                                <rect x="70" y="68" width="6" height="6" fill="#0B132B"/>
                                                <rect x="82" y="72" width="6" height="6" fill="#0B132B"/>
                                                <rect x="70" y="82" width="8" height="8" fill="#D4AF37"/>
                                                <rect x="42" y="80" width="6" height="6" fill="#0B132B"/>
                                                <rect x="54" y="82" width="6" height="6" fill="#0B132B"/>
                                            </svg>
                                        </div>

                                        <div class="small fw-bold text-body">Contactless Kiosk Pass</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">Scan upon arrival at lobby kiosk for instant keycard</div>
                                    </div>
                                </div>

                            </div>

                            <!-- Action Buttons -->
                            <div class="pt-4 border-top d-flex flex-wrap align-items-center justify-content-between gap-3">
                                
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" class="btn-gold" onclick="window.print()">
                                        <i class="fa-solid fa-download"></i>
                                        <span>Download Receipt</span>
                                    </button>
                                    <a href="{{ route('chat') }}" class="btn btn-luxury-dark">
                                        <i class="fa-solid fa-headset text-gold"></i>
                                        <span>Chat with Receptionist</span>
                                    </a>
                                </div>

                                <a href="{{ route('home') }}" class="btn-gold-outline">
                                    <i class="fa-solid fa-house"></i>
                                    <span>Return to Home</span>
                                </a>

                            </div>

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section>

@endsection

@push('styles')
<style>
    @media print {
        .luxury-navbar, .luxury-footer, .btn, a.btn-gold-outline, #toastContainer {
            display: none !important;
        }
        body {
            background: #ffffff !important;
            color: #000000 !important;
        }
        .luxury-card {
            border: 1px solid #ccc !important;
            box-shadow: none !important;
        }
    }
</style>
@endpush
