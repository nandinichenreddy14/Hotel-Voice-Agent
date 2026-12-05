@php
    $currentRoute = Route::currentRouteName() ?? '';
@endphp

<nav class="luxury-navbar py-3 px-3 px-lg-4">
    <div class="container-xl d-flex align-items-center justify-content-between">
        
        <!-- Hotel Brand Logo & AI Badge -->
        <a href="{{ route('home') }}" class="d-flex align-items-center gap-3 text-decoration-none">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #0B132B, #1E3A8A); display: flex; align-items: center; justify-content: center; border: 1.5px solid var(--color-gold); box-shadow: var(--shadow-sm);">
                <i class="fa-solid fa-crown text-gold" style="font-size: 1.2rem;"></i>
            </div>
            <div>
                <div class="brand-text fw-bold" style="font-size: 1.15rem; color: var(--color-text-main); line-height: 1.15; letter-spacing: 0.08em;">
                    SUNRISE GRAND
                </div>
                <div style="font-size: 0.72rem; color: var(--color-gold); font-weight: 600; letter-spacing: 0.18em;">
                    AI HOTEL & RESORT
                </div>
            </div>
        </a>

        <!-- Desktop Navigation Links -->
        <div class="d-none d-lg-flex align-items-center gap-1">
            <a href="{{ route('home') }}" class="nav-link-custom {{ $currentRoute === 'home' ? 'active' : '' }}">
                <i class="fa-solid fa-hotel"></i> Home
            </a>
            <a href="{{ route('chat') }}" class="nav-link-custom {{ $currentRoute === 'chat' ? 'active' : '' }}">
                <i class="fa-solid fa-headset text-gold"></i> Chat Concierge
            </a>
            <a href="{{ route('bookings.index') }}" class="nav-link-custom {{ Str::startsWith($currentRoute, 'bookings') ? 'active' : '' }}">
                <i class="fa-solid fa-calendar-check"></i> Bookings
            </a>
            <a href="{{ route('hotel-info') }}" class="nav-link-custom {{ $currentRoute === 'hotel-info' ? 'active' : '' }}">
                <i class="fa-solid fa-circle-info"></i> Hotel Info
            </a>
            <a href="{{ route('dashboard') }}" class="nav-link-custom {{ $currentRoute === 'dashboard' ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>
        </div>

        <!-- Right Quick Actions: Talk to AI CTA & Dark Mode Toggle -->
        <div class="d-none d-md-flex align-items-center gap-3">
            <!-- Dark Mode Toggle Button -->
            <button type="button" class="btn btn-sm btn-luxury-dark theme-toggle-btn" title="Toggle Appearance">
                <i class="fa-solid fa-moon theme-toggle-icon"></i>
            </button>

            <!-- Talk to AI Receptionist CTA Button -->
            <a href="{{ route('chat') }}" class="btn-gold" style="padding: 0.6rem 1.4rem; font-size: 0.9rem;">
                <i class="fa-solid fa-microphone-lines"></i>
                <span>Talk to AI Receptionist</span>
            </a>
        </div>

        <!-- Mobile Hamburger Button -->
        <div class="d-flex d-lg-none align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-luxury-dark theme-toggle-btn" title="Toggle Appearance">
                <i class="fa-solid fa-moon theme-toggle-icon"></i>
            </button>
            <button type="button" id="navbarMobileToggle" class="btn btn-sm btn-luxury-dark" style="width: 40px; height: 40px;">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobileNavDrawer" class="d-none container-fluid mt-3 pt-3 border-top d-lg-none">
        <div class="d-flex flex-column gap-2 pb-2">
            <a href="{{ route('home') }}" class="nav-link-custom {{ $currentRoute === 'home' ? 'active' : '' }}">
                <i class="fa-solid fa-hotel"></i> Home
            </a>
            <a href="{{ route('chat') }}" class="nav-link-custom {{ $currentRoute === 'chat' ? 'active' : '' }}">
                <i class="fa-solid fa-headset text-gold"></i> Chat Concierge
            </a>
            <a href="{{ route('bookings.index') }}" class="nav-link-custom {{ Str::startsWith($currentRoute, 'bookings') ? 'active' : '' }}">
                <i class="fa-solid fa-calendar-check"></i> Bookings
            </a>
            <a href="{{ route('hotel-info') }}" class="nav-link-custom {{ $currentRoute === 'hotel-info' ? 'active' : '' }}">
                <i class="fa-solid fa-circle-info"></i> Hotel Info
            </a>
            <a href="{{ route('dashboard') }}" class="nav-link-custom {{ $currentRoute === 'dashboard' ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>
            <a href="{{ route('chat') }}" class="btn-gold justify-content-center mt-2">
                <i class="fa-solid fa-microphone-lines"></i>
                <span>Talk to AI Receptionist</span>
            </a>
        </div>
    </div>
</nav>
