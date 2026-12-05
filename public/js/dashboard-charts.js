/**
 * Sunrise Grand Hotel AI - Admin Analytics & Occupancy Charts
 */

document.addEventListener('DOMContentLoaded', () => {
    initOccupancyChart();
    initRevenueDistributionChart();
});

function initOccupancyChart() {
    const canvas = document.getElementById('occupancyTrendChart');
    if (!canvas || !window.Chart) return;

    const ctx = canvas.getContext('2d');
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';

    const goldColor = isDark ? '#F59E0B' : '#D4AF37';
    const gridColor = isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(15, 23, 42, 0.08)';
    const textColor = isDark ? '#94A3B8' : '#64748B';

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [
                {
                    label: 'Occupancy Rate (%)',
                    data: [50, 67, 83, 83, 100, 100, 67],
                    borderColor: goldColor,
                    backgroundColor: isDark ? 'rgba(245, 158, 11, 0.15)' : 'rgba(212, 175, 55, 0.15)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: goldColor,
                    pointRadius: 5
                },
                {
                    label: 'AI Handled Interactions',
                    data: [82, 95, 110, 128, 145, 160, 142],
                    borderColor: '#3B82F6',
                    backgroundColor: 'transparent',
                    borderDash: [5, 5],
                    tension: 0.3,
                    pointRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: { color: textColor, font: { family: 'Plus Jakarta Sans' } }
                }
            },
            scales: {
                x: {
                    grid: { color: gridColor },
                    ticks: { color: textColor }
                },
                y: {
                    grid: { color: gridColor },
                    ticks: { color: textColor }
                }
            }
        }
    });
}

function initRevenueDistributionChart() {
    const canvas = document.getElementById('revenueDistributionChart');
    if (!canvas || !window.Chart) return;

    const ctx = canvas.getContext('2d');
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    const textColor = isDark ? '#94A3B8' : '#64748B';

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Presidential Suite (₹42k)', 'Deluxe Ocean (₹32k)', 'Standard Comfort (₹15k)'],
            datasets: [{
                data: [47, 36, 17],
                backgroundColor: [
                    '#D4AF37',
                    '#1E3A8A',
                    '#64748B'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: textColor, boxWidth: 12, font: { family: 'Plus Jakarta Sans' } }
                }
            },
            cutout: '72%'
        }
    });
}
