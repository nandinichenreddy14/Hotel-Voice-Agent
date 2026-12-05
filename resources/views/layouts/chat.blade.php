<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale() ?? 'en') }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() ?? '' }}">
    <title>@yield('title', 'Aria AI Receptionist | Sunrise Grand Hotel AI')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Luxury Hotel Theme CSS -->
    <link rel="stylesheet" href="{{ asset('css/luxury-hotel.css') }}">

    @stack('styles')
</head>
<body style="height: 100vh; overflow: hidden; display: flex; flex-direction: column;">

    <!-- Top Chat Header Bar -->
    <header class="luxury-navbar py-2 px-3 d-flex align-items-center justify-content-between border-bottom" style="height: 65px;">
        <div class="d-flex align-items-center gap-3">
            <button type="button" id="sidebarToggleBtn" class="btn btn-sm btn-luxury-dark d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; border-radius: 8px;" title="Toggle Chat Sidebar">
                <i class="fa-solid fa-bars-staggered"></i>
            </button>
            <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <span style="width: 32px; height: 32px; border-radius: 8px; background: linear-gradient(135deg, #0F1D38, #1E3A8A); display: flex; align-items: center; justify-content: center; border: 1px solid var(--color-gold);">
                    <i class="fa-solid fa-hotel text-gold" style="font-size: 0.9rem;"></i>
                </span>
                <div>
                    <div class="brand-text fw-bold" style="font-size: 0.95rem; color: var(--color-text-main); line-height: 1.1;">SUNRISE GRAND</div>
                    <div style="font-size: 0.7rem; color: var(--color-gold); letter-spacing: 0.15em;">AI RECEPTIONIST</div>
                </div>
            </a>
        </div>

        <!-- Center Status: Aria Online & Voice Ready -->
        <div class="d-none d-md-flex align-items-center gap-2">
            <span class="d-inline-block rounded-circle bg-success" style="width: 8px; height: 8px;"></span>
            <span style="font-size: 0.85rem; font-weight: 600; color: var(--color-text-main);">Aria AI Active</span>
            <span class="text-muted" style="font-size: 0.75rem;">• 5-Star Voice & Concierge Agent</span>
        </div>

        <!-- Right Quick Controls -->
        <div class="d-flex align-items-center gap-2">
            <div id="voiceStatusPill">
                <span class="badge-gold">
                    <i class="fa-solid fa-microphone"></i> Voice Ready
                </span>
            </div>
            <a href="{{ route('home') }}" class="btn btn-sm btn-luxury-dark d-none d-sm-inline-flex">
                <i class="fa-solid fa-house"></i> Hotel Home
            </a>
            <button type="button" class="btn btn-sm btn-luxury-dark theme-toggle-btn" title="Toggle Appearance">
                <i class="fa-solid fa-moon theme-toggle-icon"></i>
            </button>
        </div>
    </header>

    <!-- Main Chat Workspace (Sidebar + Message Stream) -->
    <div class="chat-container-wrapper">
        @yield('content')
    </div>

    <!-- Dynamic Toast Container -->
    @include('components.toast')

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Core Luxury & Chat Client JS -->
    <script src="{{ asset('js/luxury-app.js') }}"></script>
    <script src="{{ asset('js/chat-agent.js') }}"></script>

    @stack('scripts')
</body>
</html>
