@props(['facility'])

<div class="luxury-card h-100 d-flex flex-column">
    <div class="position-relative overflow-hidden" style="height: 200px; background-color: #0F172A;">
        <img src="{{ $facility['image'] }}" 
             alt="{{ $facility['name'] }}" 
             class="w-100 h-100 object-fit-cover" 
             style="transition: transform 0.4s ease;"
             loading="lazy">
        
        <div class="position-absolute top-0 end-0 m-3">
            <span class="badge-gold">
                {{ $facility['category'] ?? 'Facility' }}
            </span>
        </div>

        <div class="position-absolute bottom-0 start-0 m-3 px-3 py-1 rounded-pill" style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(8px); border: 1px solid var(--color-border-gold); color: #FFFFFF; font-size: 0.78rem;">
            <i class="fa-solid fa-clock text-gold me-1"></i> {{ $facility['timing'] }}
        </div>
    </div>

    <div class="p-4 d-flex flex-column flex-grow-1">
        <div class="d-flex align-items-center gap-2 mb-2">
            <div style="width: 32px; height: 32px; border-radius: 8px; background: var(--color-surface-subtle); display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid {{ $facility['icon'] }} text-gold" style="font-size: 0.95rem;"></i>
            </div>
            <h5 class="mb-0" style="font-size: 1.15rem;">{{ $facility['name'] }}</h5>
        </div>

        <p class="text-muted small mb-4 flex-grow-1" style="line-height: 1.6;">
            {{ $facility['description'] }}
        </p>

        <div class="pt-3 border-top d-flex align-items-center justify-content-between">
            <span class="badge bg-secondary bg-opacity-25 text-body small">
                {{ $facility['tag'] ?? 'Included for Residents' }}
            </span>
            <a href="{{ route('hotel-info') }}" class="small fw-semibold text-gold">
                Learn Details <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>
