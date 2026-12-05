@props(['bookingHistory' => []])

<aside id="chatSidebar" class="chat-sidebar">
    
    <!-- Top Branding & New Chat -->
    <div class="p-3 border-bottom">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <div style="width: 34px; height: 34px; border-radius: 8px; background: linear-gradient(135deg, #0B132B, #1E3A8A); display: flex; align-items: center; justify-content: center; border: 1px solid var(--color-gold);">
                    <i class="fa-solid fa-crown text-gold" style="font-size: 0.85rem;"></i>
                </div>
                <div>
                    <span class="brand-text fw-bold text-body" style="font-size: 0.95rem; line-height: 1.1;">SUNRISE GRAND</span>
                    <div style="font-size: 0.65rem; color: var(--color-gold); letter-spacing: 0.1em;">AI RECEPTION</div>
                </div>
            </a>
            
            <button type="button" class="btn btn-sm btn-luxury-dark d-lg-none" onclick="document.getElementById('chatSidebar').classList.remove('mobile-open')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- + New Conversation Button -->
        <button type="button" id="newChatBtn" class="btn-gold w-100 justify-content-center py-2" style="font-size: 0.9rem;">
            <i class="fa-solid fa-plus"></i>
            <span>New Conversation</span>
        </button>
    </div>

    <!-- Scrollable Center Section -->
    <div class="flex-grow-1 overflow-y-auto p-3 d-flex flex-column gap-3">
        
        <!-- Booking History Section -->
        <div>
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-uppercase small fw-bold text-muted" style="letter-spacing: 0.08em; font-size: 0.72rem;">
                    <i class="fa-solid fa-clock-rotate-left me-1"></i> Booking History
                </span>
                <a href="{{ route('bookings.index') }}" class="small text-gold" style="font-size: 0.72rem;">View All</a>
            </div>

            <!-- TODO: Fetch booking data dynamically -->
            <div class="d-flex flex-column gap-2">
                @forelse($bookingHistory as $history)
                    <div class="p-2 rounded-3 border" style="background-color: var(--color-surface-subtle); border-color: var(--color-border); font-size: 0.82rem;">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="fw-bold text-body">Room {{ $history['room'] }}</span>
                            <span class="badge {{ $history['badge_class'] ?? 'badge-gold' }}" style="font-size: 0.65rem; padding: 2px 6px;">
                                {{ $history['status'] }}
                            </span>
                        </div>
                        <div class="text-muted" style="font-size: 0.75rem;">
                            {{ $history['type'] }} • {{ $history['dates'] }}
                        </div>
                    </div>
                @empty
                    <div class="text-center py-3 text-muted small">
                        No previous bookings found.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Quick Hotel Information Links -->
        <div class="pt-2 border-top">
            <span class="text-uppercase small fw-bold text-muted d-block mb-2" style="letter-spacing: 0.08em; font-size: 0.72rem;">
                <i class="fa-solid fa-circle-info me-1"></i> Hotel Information
            </span>

            <div class="d-flex flex-column gap-1">
                <a href="{{ route('hotel-info') }}" class="btn btn-sm btn-luxury-dark justify-content-start text-start py-2 border-0" style="font-size: 0.82rem;">
                    <i class="fa-solid fa-clock text-gold me-2" style="width: 16px;"></i> Check-in & Check-out
                </a>
                <a href="{{ route('hotel-info') }}#wifi" class="btn btn-sm btn-luxury-dark justify-content-start text-start py-2 border-0" style="font-size: 0.82rem;">
                    <i class="fa-solid fa-wifi text-gold me-2" style="width: 16px;"></i> High-Speed Wi-Fi
                </a>
                <a href="{{ route('hotel-info') }}#restaurant" class="btn btn-sm btn-luxury-dark justify-content-start text-start py-2 border-0" style="font-size: 0.82rem;">
                    <i class="fa-solid fa-utensils text-gold me-2" style="width: 16px;"></i> Aura Restaurant & Bar
                </a>
                <a href="{{ route('hotel-info') }}#pool" class="btn btn-sm btn-luxury-dark justify-content-start text-start py-2 border-0" style="font-size: 0.82rem;">
                    <i class="fa-solid fa-water-ladder text-gold me-2" style="width: 16px;"></i> Rooftop Infinity Pool
                </a>
                <a href="{{ route('hotel-info') }}#gym" class="btn btn-sm btn-luxury-dark justify-content-start text-start py-2 border-0" style="font-size: 0.82rem;">
                    <i class="fa-solid fa-dumbbell text-gold me-2" style="width: 16px;"></i> 24/7 TechnoGym
                </a>
            </div>
        </div>

        <!-- AI Assistant Status Card -->
        <div class="p-3 rounded-3 mt-auto" style="background: linear-gradient(135deg, rgba(212, 175, 55, 0.08) 0%, rgba(30, 58, 138, 0.08) 100%); border: 1px solid var(--color-border-gold);">
            <div class="d-flex align-items-center gap-2 mb-1">
                <i class="fa-solid fa-sparkles text-gold"></i>
                <span class="fw-bold small text-body">Aria AI Concierge</span>
            </div>
            <p class="text-muted small mb-0" style="font-size: 0.72rem; line-height: 1.4;">
                Trained on verified Sunrise Grand policies, real-time room inventory, and RAG knowledge base.
            </p>
        </div>

    </div>

    <!-- Bottom Footer: Settings & Preferences -->
    <div class="p-3 border-top bg-surface d-flex align-items-center justify-content-between">
        <button type="button" class="btn btn-sm btn-luxury-dark d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#chatSettingsModal">
            <i class="fa-solid fa-gear text-gold"></i>
            <span>Settings</span>
        </button>

        <button type="button" class="btn btn-sm btn-luxury-dark theme-toggle-btn" title="Toggle Appearance">
            <i class="fa-solid fa-moon theme-toggle-icon"></i>
        </button>
    </div>
</aside>
