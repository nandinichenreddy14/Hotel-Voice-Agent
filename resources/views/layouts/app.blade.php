<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale() ?? 'en') }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() ?? '' }}">
    <title>@yield('title', 'Sunrise Grand Hotel AI | 5-Star Luxury Voice Receptionist')</title>
    <meta name="description" content="@yield('meta_description', 'Experience bespoke 5-star hospitality with Sunrise Grand Hotel AI Voice Receptionist. Real-time suite reservations, dining concierge, and personalized luxury services.')">

    <!-- Fonts: Google Fonts (Cinzel, Playfair Display, Plus Jakarta Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Custom Luxury Hotel Theme CSS -->
    <link rel="stylesheet" href="{{ asset('css/luxury-hotel.css') }}">

    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Header Navigation Bar Component -->
    @include('components.navbar')

    <!-- Main Content Viewport -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Luxury Footer Component -->
    @include('components.footer')

    <!-- Dynamic Toast Notification Container Component -->
    @include('components.toast')

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Custom Luxury App JS -->
    <script src="{{ asset('js/luxury-app.js') }}"></script>

    @stack('scripts')
</body>
</html>
