@props([
    'title',
    'value',
    'icon' => 'fa-hotel',
    'subtitle' => null,
    'trend' => null,
    'trendUp' => true,
    'accent' => 'gold'
])

<div class="luxury-card p-4 h-100 position-relative overflow-hidden">
    <div class="d-flex align-items-start justify-content-between mb-3">
        <div>
            <div class="text-muted small text-uppercase fw-semibold" style="letter-spacing: 0.05em; font-size: 0.78rem;">
                {{ $title }}
            </div>
            <div class="fw-bold mt-1" style="font-size: 1.85rem; font-family: var(--font-heading); color: var(--color-text-main);">
                {{ $value }}
            </div>
        </div>

        <div style="width: 48px; height: 48px; border-radius: 12px; background: var(--color-surface-subtle); border: 1px solid var(--color-border); display: flex; align-items: center; justify-content: center;">
            <i class="fa-solid {{ $icon }} text-gold" style="font-size: 1.25rem;"></i>
        </div>
    </div>

    @if($subtitle || $trend)
        <div class="d-flex align-items-center gap-2 small">
            @if($trend)
                <span class="{{ $trendUp ? 'text-success' : 'text-danger' }} fw-bold">
                    <i class="fa-solid {{ $trendUp ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }} me-1"></i>{{ $trend }}
                </span>
            @endif
            @if($subtitle)
                <span class="text-muted">{{ $subtitle }}</span>
            @endif
        </div>
    @endif

    <div class="position-absolute bottom-0 start-0 end-0" style="height: 3px; background: linear-gradient(90deg, var(--color-gold) 0%, transparent 100%);"></div>
</div>
