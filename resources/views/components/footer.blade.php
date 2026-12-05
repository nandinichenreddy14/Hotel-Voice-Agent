<footer class="luxury-footer mt-auto">
    <div class="container-xl">
        <div class="row g-4 mb-5">
            
            <!-- Column 1: Hotel Brand & AI Concierge -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #0B132B, #1E3A8A); display: flex; align-items: center; justify-content: center; border: 1.5px solid var(--color-gold);">
                        <i class="fa-solid fa-crown text-gold" style="font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <div class="brand-text fw-bold text-white" style="font-size: 1.15rem; letter-spacing: 0.08em;">
                            SUNRISE GRAND
                        </div>
                        <div style="font-size: 0.72rem; color: var(--color-gold); font-weight: 600; letter-spacing: 0.18em;">
                            AI HOTEL & RESORT
                        </div>
                    </div>
                </div>
                <p class="text-secondary small mb-4" style="line-height: 1.7;">
                    Experience uninterrupted 5-star luxury guided by artificial intelligence. From voice-assisted room bookings to culinary reservations and in-suite butler dispatch, our hotel blends timeless opulence with advanced intelligence.
                </p>
                <div class="d-flex align-items-center gap-2">
                    <a href="https://instagram.com" target="_blank" class="btn btn-sm btn-luxury-dark text-secondary" style="width: 36px; height: 36px; border-radius: 50%; padding: 0; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="https://facebook.com" target="_blank" class="btn btn-sm btn-luxury-dark text-secondary" style="width: 36px; height: 36px; border-radius: 50%; padding: 0; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://linkedin.com" target="_blank" class="btn btn-sm btn-luxury-dark text-secondary" style="width: 36px; height: 36px; border-radius: 50%; padding: 0; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>
                    <a href="https://twitter.com" target="_blank" class="btn btn-sm btn-luxury-dark text-secondary" style="width: 36px; height: 36px; border-radius: 50%; padding: 0; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fa-brands fa-x-twitter"></i>
                    </a>
                </div>
            </div>

            <!-- Column 2: Quick Links -->
            <div class="col-lg-2 col-md-6 col-6">
                <h5>Navigation</h5>
                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li><a href="{{ route('home') }}" class="text-secondary"><i class="fa-solid fa-angle-right text-gold me-2"></i>Home</a></li>
                    <li><a href="{{ route('chat') }}" class="text-secondary"><i class="fa-solid fa-angle-right text-gold me-2"></i>AI Concierge</a></li>
                    <li><a href="{{ route('bookings.index') }}" class="text-secondary"><i class="fa-solid fa-angle-right text-gold me-2"></i>Accommodations</a></li>
                    <li><a href="{{ route('hotel-info') }}" class="text-secondary"><i class="fa-solid fa-angle-right text-gold me-2"></i>Hotel Policies</a></li>
                    <li><a href="{{ route('dashboard') }}" class="text-secondary"><i class="fa-solid fa-angle-right text-gold me-2"></i>Admin Operations</a></li>
                </ul>
            </div>

            <!-- Column 3: Hotel Policies & Timings -->
            <div class="col-lg-3 col-md-6 col-6">
                <h5>Guest Timings</h5>
                <ul class="list-unstyled d-flex flex-column gap-2 small text-secondary">
                    <li><strong class="text-white">Check-in:</strong> 2:00 PM</li>
                    <li><strong class="text-white">Check-out:</strong> 11:00 AM</li>
                    <li><strong class="text-white">Breakfast:</strong> 7:00 AM – 10:00 AM</li>
                    <li><strong class="text-white">Aura Dining:</strong> 7:00 AM – 10:00 PM</li>
                    <li><strong class="text-white">Infinity Pool:</strong> 6:00 AM – 9:00 PM</li>
                    <li><strong class="text-white">Fitness Center:</strong> Open 24 Hours</li>
                </ul>
            </div>

            <!-- Column 4: Contact & Concierge -->
            <div class="col-lg-3 col-md-6">
                <h5>Bespoke Concierge</h5>
                <p class="text-secondary small mb-2">
                    <i class="fa-solid fa-location-dot text-gold me-2"></i> 104 Marine Promenade, Golden Bay
                </p>
                <p class="text-secondary small mb-2">
                    <i class="fa-solid fa-phone text-gold me-2"></i> +91 (022) 800-SUNRISE
                </p>
                <p class="text-secondary small mb-3">
                    <i class="fa-solid fa-envelope text-gold me-2"></i> concierge@sunrisegrandhotel.com
                </p>
                <div class="p-3 rounded-3" style="background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(212, 175, 55, 0.25);">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="fa-solid fa-microphone-lines text-gold"></i>
                        <span class="text-white fw-bold small">Instant Voice Assistant</span>
                    </div>
                    <p class="text-secondary small mb-2" style="font-size: 0.75rem;">
                        Speak with our AI Receptionist anytime for rapid inquiries or room reservations.
                    </p>
                    <a href="{{ route('chat') }}" class="btn btn-sm btn-gold w-100 py-1" style="font-size: 0.8rem;">
                        Launch Voice Receptionist
                    </a>
                </div>
            </div>

        </div>

        <!-- Sub-footer bar -->
        <div class="pt-4 border-top border-secondary border-opacity-25 d-flex flex-column flex-md-row align-items-center justify-content-between small text-secondary">
            <div>
                © {{ date('Y') }} <strong>Sunrise Grand Hotel AI</strong>. All Rights Reserved. Crafted for Ultra-Luxury Hospitality.
            </div>
            <div class="d-flex gap-3 mt-2 mt-md-0">
                <a href="{{ route('hotel-info') }}" class="text-secondary">Privacy Policy</a>
                <span>•</span>
                <a href="{{ route('hotel-info') }}" class="text-secondary">Terms of Service</a>
                <span>•</span>
                <a href="{{ route('hotel-info') }}" class="text-secondary">Security & Compliance</a>
            </div>
        </div>
    </div>
</footer>
