@extends('layouts.app')

@section('title', 'Operations & AI Receptionist Dashboard | Sunrise Grand Hotel AI')
@section('meta_description', 'Executive hotel operations dashboard for Sunrise Grand Hotel AI. Real-time room inventory, revenue analytics, guest status, and AI voice receptionist interactions.')

@section('content')

    <!-- Dashboard Top Bar -->
    <section class="py-4 border-bottom" style="background-color: var(--color-surface);">
        <div class="container-xl">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge-gold">
                            <i class="fa-solid fa-crown text-gold"></i> Executive Control Center
                        </span>
                        <span class="text-muted small">• Live Room & AI Agent Status</span>
                    </div>
                    <h1 class="h3 fw-bold mb-0" style="font-family: var(--font-heading);">
                        Sunrise Grand Operations Dashboard
                    </h1>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="badge-success py-2 px-3">
                        <i class="fa-solid fa-signal me-1"></i> AI Voice Agent: Online (100% Health)
                    </span>
                    <a href="{{ route('chat') }}" class="btn-gold" style="padding: 0.5rem 1.25rem; font-size: 0.85rem;">
                        <i class="fa-solid fa-headset"></i> Live Reception View
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Dashboard Analytics & Table Viewport -->
    <section class="py-5" style="background-color: var(--color-bg);">
        <div class="container-xl">
            
            <!-- 1. KPI Metric Cards (Total Rooms, Booked Rooms, Available Rooms, Revenue) -->
            <!-- =================================================================== -->
            <!-- TODO: Fetch booking data from database or Python API               -->
            <!-- =================================================================== -->
            <div class="row g-4 mb-4">
                
                <!-- Card 1: Total Rooms -->
                <div class="col-sm-6 col-xl-3">
                    @include('components.stat-card', [
                        'title' => 'Total Rooms',
                        'value' => $stats['total_rooms'],
                        'icon' => 'fa-door-closed',
                        'subtitle' => 'All Wings Operational',
                        'trend' => '6 Total Units',
                        'trendUp' => true
                    ])
                </div>

                <!-- Card 2: Booked Rooms -->
                <div class="col-sm-6 col-xl-3">
                    @include('components.stat-card', [
                        'title' => 'Booked Rooms',
                        'value' => $stats['booked_rooms'],
                        'icon' => 'fa-bed',
                        'subtitle' => 'Occupancy Rate: ' . $stats['occupancy_rate'] . '%',
                        'trend' => '+14% vs Last Week',
                        'trendUp' => true
                    ])
                </div>

                <!-- Card 3: Available Rooms -->
                <div class="col-sm-6 col-xl-3">
                    @include('components.stat-card', [
                        'title' => 'Available Rooms',
                        'value' => $stats['available_rooms'],
                        'icon' => 'fa-key',
                        'subtitle' => 'Ready for Instant Booking',
                        'trend' => '2 Rooms Vacant',
                        'trendUp' => true
                    ])
                </div>

                <!-- Card 4: Revenue -->
                <div class="col-sm-6 col-xl-3">
                    @include('components.stat-card', [
                        'title' => 'Today Revenue',
                        'value' => '₹' . number_format($stats['revenue_today']),
                        'icon' => 'fa-chart-line',
                        'subtitle' => 'Month: ₹' . number_format($stats['revenue_month']),
                        'trend' => '+18.4% MoM Growth',
                        'trendUp' => true
                    ])
                </div>

            </div>

            <!-- 2. Charts Section (Occupancy Trend & Revenue Breakdown) -->
            <div class="row g-4 mb-5">
                
                <!-- Chart 1: Occupancy & AI Workload Trend -->
                <div class="col-lg-8">
                    <div class="luxury-card p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div>
                                <h4 class="mb-0" style="font-size: 1.25rem;">Weekly Occupancy & AI Handled Interactions</h4>
                                <div class="text-muted small">Tracking guest demand and automated voice inquiries</div>
                            </div>
                            <span class="badge-gold">Last 7 Days</span>
                        </div>

                        <div style="height: 280px; position: relative;">
                            <canvas id="occupancyTrendChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Chart 2: Revenue Distribution Doughnut -->
                <div class="col-lg-4">
                    <div class="luxury-card p-4 h-100 d-flex flex-column">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div>
                                <h4 class="mb-0" style="font-size: 1.25rem;">Revenue by Tier</h4>
                                <div class="text-muted small">Suite vs Deluxe vs Standard</div>
                            </div>
                            <i class="fa-solid fa-chart-pie text-gold"></i>
                        </div>

                        <div class="flex-grow-1" style="height: 220px; position: relative;">
                            <canvas id="revenueDistributionChart"></canvas>
                        </div>

                        <div class="pt-3 border-top mt-3 small text-muted text-center">
                            Presidential Suites generate <strong>47%</strong> of total monthly guest revenue.
                        </div>
                    </div>
                </div>

            </div>

            <!-- 3. Room Management Table -->
            <div class="luxury-card p-4 mb-5">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
                    <div>
                        <h4 class="mb-0" style="font-size: 1.3rem;">Current Room Status & Inventory</h4>
                        <div class="text-muted small">Direct sync with hotel PMS and front desk</div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('bookings.index') }}" class="btn-gold-outline" style="font-size: 0.85rem; padding: 0.4rem 1.1rem;">
                            <i class="fa-solid fa-plus"></i> Manual Reservation
                        </a>
                        <button type="button" class="btn btn-luxury-dark" style="font-size: 0.85rem; padding: 0.4rem 1rem;" onclick="showToast('info', 'Synced', 'Room inventory synchronized with data/bookings.json.')">
                            <i class="fa-solid fa-rotate"></i> Refresh
                        </button>
                    </div>
                </div>

                <!-- Responsive Table -->
                <div class="table-responsive">
                    <table class="table align-middle table-hover mb-0">
                        <thead class="table-light" style="background-color: var(--color-surface-subtle); color: var(--color-text-muted); font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.05em;">
                            <tr>
                                <th class="py-3 px-3">Room Number</th>
                                <th class="py-3">Room Type</th>
                                <th class="py-3">Customer / Guest</th>
                                <th class="py-3">Check-In / Out</th>
                                <th class="py-3">Booking Channel</th>
                                <th class="py-3">Status</th>
                                <th class="py-3 text-end px-3">Action</th>
                            </tr>
                        </thead>
                        <tbody style="font-size: 0.92rem;">
                            <!-- ========================================================= -->
                            <!-- TODO: Fetch booking data dynamically                     -->
                            <!-- ========================================================= -->
                            @foreach($roomBookings as $room)
                                <tr>
                                    <td class="px-3 fw-bold text-body">
                                        <div class="d-flex align-items-center gap-2">
                                            <span style="width: 32px; height: 32px; border-radius: 8px; background: var(--color-surface-subtle); display: inline-flex; align-items: center; justify-content: center; border: 1px solid var(--color-border); font-size: 0.85rem; font-weight: 700; color: var(--color-gold);">
                                                {{ $room['room_number'] }}
                                            </span>
                                            <span>Room {{ $room['room_number'] }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary bg-opacity-25 text-body">
                                            {{ $room['room_type'] }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($room['customer'] === 'Available for Booking')
                                            <span class="text-muted fst-italic">— Available —</span>
                                        @else
                                            <div class="fw-semibold text-body">{{ $room['customer'] }}</div>
                                            <div class="small text-muted">₹{{ number_format($room['amount']) }} Guaranteed</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-muted small">
                                            {{ $room['check_in'] }} → {{ $room['check_out'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="small text-body">
                                            <i class="fa-solid fa-headset text-gold me-1"></i> {{ $room['channel'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $room['status_class'] }}">
                                            {{ $room['status'] }}
                                        </span>
                                    </td>
                                    <td class="text-end px-3">
                                        @if($room['status'] === 'Available')
                                            <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-gold py-1 px-3" style="font-size: 0.8rem;">
                                                Assign
                                            </a>
                                        @else
                                            <button type="button" class="btn btn-sm btn-luxury-dark py-1 px-2" style="font-size: 0.8rem;" onclick="showToast('info', 'Guest Record', 'Viewing Folio for {{ $room['customer'] }}.')">
                                                <i class="fa-solid fa-eye"></i> View
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 4. Live AI Receptionist Activity Log -->
            <!-- =================================================================== -->
            <!-- TODO: Connect Python AI API here (Live stream from main.py / logs) -->
            <!-- =================================================================== -->
            <div class="luxury-card p-4">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h4 class="mb-0" style="font-size: 1.25rem;">Live AI Voice Receptionist Log</h4>
                        <div class="text-muted small">Real-time transcript stream from Python FastAPI / Whisper & Gemini</div>
                    </div>
                    <span class="badge-gold">
                        <i class="fa-solid fa-bolt"></i> Low Latency Stream
                    </span>
                </div>

                <div class="d-flex flex-column gap-3">
                    @foreach($recentAiInteractions as $item)
                        <div class="p-3 rounded-3 border d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3" style="background-color: var(--color-surface-subtle); border-color: var(--color-border);">
                            <div class="d-flex align-items-start gap-3">
                                <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--color-gold-light); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="fa-solid fa-microphone text-gold"></i>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fw-bold text-body">{{ $item['guest'] }}</span>
                                        <span class="text-muted small">• {{ $item['time'] }}</span>
                                        <span class="badge bg-secondary bg-opacity-25 text-body small">{{ $item['intent'] }}</span>
                                    </div>
                                    <p class="small text-muted mb-0 mt-1" style="line-height: 1.5;">
                                        "{{ $item['query'] }}"
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-3 text-nowrap">
                                <span class="badge-success small">
                                    <i class="fa-solid fa-face-smile me-1"></i> {{ $item['sentiment'] }}
                                </span>
                                <span class="small text-muted">
                                    <i class="fa-solid fa-stopwatch me-1"></i> {{ $item['voice_duration'] }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </section>

@endsection

@push('scripts')
<!-- Chart.js CDN for Admin Analytics Charts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/dashboard-charts.js') }}"></script>
@endpush
