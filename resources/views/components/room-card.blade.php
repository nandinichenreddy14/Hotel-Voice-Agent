@props(['room'])

<div class="luxury-card h-100 d-flex flex-column position-relative">
    
    <!-- Image Header with Badges -->
    <div class="position-relative overflow-hidden" style="height: 240px; background-color: #0F172A;">
        <img src="{{ $room['image'] ?? 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=800&q=80' }}" 
             alt="{{ $room['name'] ?? $room['type'] }}" 
             class="w-100 h-100 object-fit-cover transition-transform" 
             style="transition: transform 0.5s ease;"
             loading="lazy">
        
        <div class="position-absolute top-0 start-0 m-3 d-flex flex-column gap-1">
            <span class="badge-gold">
                <i class="fa-solid fa-crown"></i> {{ $room['type'] }}
            </span>
            @if(!empty($room['badge']))
                <span class="badge-success">
                    {{ $room['badge'] }}
                </span>
            @endif
        </div>

        <div class="position-absolute bottom-0 end-0 m-3 px-3 py-1 rounded-pill" style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(8px); border: 1px solid var(--color-border-gold); color: #FFFFFF; font-size: 0.8rem;">
            <i class="fa-solid fa-star text-gold"></i> {{ $room['rating'] ?? '4.9' }}
        </div>
    </div>

    <!-- Card Body -->
    <div class="p-4 d-flex flex-column flex-grow-1">
        <div class="d-flex align-items-baseline justify-content-between mb-2">
            <h4 class="mb-0" style="font-size: 1.25rem;">{{ $room['name'] ?? $room['type'] }}</h4>
            @if(!empty($room['room_number']))
                <span class="badge bg-secondary bg-opacity-25 text-body small">Room #{{ $room['room_number'] }}</span>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3 text-muted small mb-3">
            <span><i class="fa-solid fa-user-group text-gold me-1"></i> {{ $room['capacity'] ?? '2 Guests' }}</span>
            <span>•</span>
            <span><i class="fa-solid fa-bed text-gold me-1"></i> {{ $room['bed'] ?? 'King Bed' }}</span>
            <span>•</span>
            <span><i class="fa-solid fa-expand text-gold me-1"></i> {{ $room['size'] ?? '350 sq ft' }}</span>
        </div>

        <!-- Price Tag -->
        <div class="mb-3 p-3 rounded-3" style="background-color: var(--color-surface-subtle); border: 1px solid var(--color-border);">
            <div class="small text-muted">Nightly Rate</div>
            <div class="d-flex align-items-baseline gap-2">
                <span class="text-gold fw-bold" style="font-size: 1.6rem; font-family: var(--font-heading);">
                    ₹{{ number_format($room['price'] ?? 2500) }}
                </span>
                <span class="small text-muted">/ night + taxes</span>
                @if(!empty($room['original_price']))
                    <span class="small text-decoration-line-through text-muted ms-auto">₹{{ number_format($room['original_price']) }}</span>
                @endif
            </div>
        </div>

        <!-- Amenities List -->
        <div class="mb-4 flex-grow-1">
            <div class="small fw-bold text-uppercase text-muted mb-2" style="letter-spacing: 0.05em; font-size: 0.75rem;">
                Signature Inclusions
            </div>
            <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small">
                @foreach(array_slice($room['amenities'] ?? ['Free 500 Mbps Wi-Fi', 'Smart TV', 'Rain Shower', 'Complimentary Breakfast'], 0, 4) as $amenity)
                    <li class="d-flex align-items-center gap-2 text-body">
                        <i class="fa-solid fa-check text-gold" style="font-size: 0.8rem;"></i>
                        <span>{{ $amenity }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Book Now Button & Voice Inquiry -->
        <div class="mt-auto d-flex gap-2">
            <button type="button" 
                    class="btn-gold flex-grow-1 justify-content-center btn-book-room"
                    data-room-number="{{ $room['room_number'] ?? '201' }}"
                    data-room-type="{{ $room['name'] ?? $room['type'] }}"
                    data-room-price="{{ $room['price'] ?? 2500 }}">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Book Now</span>
            </button>
            <a href="{{ route('chat') }}" class="btn btn-luxury-dark" title="Ask AI Receptionist about this room">
                <i class="fa-solid fa-headset text-gold"></i>
            </a>
        </div>
    </div>
</div>
