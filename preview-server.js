import http from 'http';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const PORT = 8080;

// Helper to read and render Blade templates for browser preview
function renderView(viewName, data = {}) {
    const layoutAppPath = path.join(__dirname, 'resources', 'views', 'layouts', 'app.blade.php');
    const layoutChatPath = path.join(__dirname, 'resources', 'views', 'layouts', 'chat.blade.php');
    const viewPath = path.join(__dirname, 'resources', 'views', `${viewName}.blade.php`);

    if (!fs.existsSync(viewPath)) {
        return `<h1>View ${viewName} not found</h1>`;
    }

    let viewContent = fs.readFileSync(viewPath, 'utf8');
    const isChatLayout = viewContent.includes("@extends('layouts.chat')");
    let layoutContent = fs.readFileSync(isChatLayout ? layoutChatPath : layoutAppPath, 'utf8');

    // Extract title & meta description
    const titleMatch = viewContent.match(/@section\('title',\s*'([^']+)'\)/);
    const title = titleMatch ? titleMatch[1] : 'Sunrise Grand Hotel AI';
    layoutContent = layoutContent.replace(/@yield\('title',[^)]+\)/g, title);

    const descMatch = viewContent.match(/@section\('meta_description',\s*'([^']+)'\)/);
    const desc = descMatch ? descMatch[1] : 'Sunrise Grand Hotel 5-Star Luxury Voice Receptionist';
    layoutContent = layoutContent.replace(/@yield\('meta_description',[^)]+\)/g, desc);

    // Extract content block
    const contentMatch = viewContent.match(/@section\('content'\)([\s\S]*?)@endsection/);
    let bodyContent = contentMatch ? contentMatch[1] : viewContent;

    // Resolve component includes
    const componentRegex = /@include\('components\.([a-zA-Z0-9_-]+)'(?:,\s*(\[[^\]]+\]))?\)/g;
    bodyContent = bodyContent.replace(componentRegex, (match, compName) => {
        const compPath = path.join(__dirname, 'resources', 'views', 'components', `${compName}.blade.php`);
        if (fs.existsSync(compPath)) {
            return fs.readFileSync(compPath, 'utf8');
        }
        return '';
    });

    // Also resolve in layout
    layoutContent = layoutContent.replace(componentRegex, (match, compName) => {
        const compPath = path.join(__dirname, 'resources', 'views', 'components', `${compName}.blade.php`);
        if (fs.existsSync(compPath)) {
            return fs.readFileSync(compPath, 'utf8');
        }
        return '';
    });

    // Insert body into layout
    let html = layoutContent.replace(/@yield\('content'\)/g, bodyContent);

    // Resolve Blade tokens: {{ asset('...') }} -> /...
    html = html.replace(/\{\{\s*asset\('([^']+)'\)\s*\}\}/g, '/$1');
    
    // Resolve route links
    html = html.replace(/\{\{\s*route\('home'\)\s*\}\}/g, '/');
    html = html.replace(/\{\{\s*route\('chat'\)\s*\}\}/g, '/chat');
    html = html.replace(/\{\{\s*route\('hotel-info'\)\s*\}\}/g, '/hotel-info');
    html = html.replace(/\{\{\s*route\('bookings\.index'\)\s*\}\}/g, '/bookings');
    html = html.replace(/\{\{\s*route\('bookings\.store'\)\s*\}\}/g, '/booking-success');
    html = html.replace(/\{\{\s*route\('bookings\.success'\)\s*\}\}/g, '/booking-success');
    html = html.replace(/\{\{\s*route\('dashboard'\)\s*\}\}/g, '/dashboard');

    // Clean remaining Blade directives
    html = html.replace(/@csrf/g, '<input type="hidden" name="_token" value="preview_token">');
    html = html.replace(/@stack\('[^']+'\)/g, '');
    html = html.replace(/@push\('[^']+'\)[\s\S]*?@endpush/g, '');
    html = html.replace(/@props\([^)]+\)/g, '');

    // Process loops and variables with simulated mock data
    html = processMockBladeData(html, viewName);

    return html;
}

function processMockBladeData(html, viewName) {
    // Rooms loop mock for home and booking
    const rooms = [
        {
            room_number: 101,
            name: 'Standard Room (East Wing)',
            type: 'Standard Room',
            price: 2500,
            original_price: 3200,
            badge: 'Great Value',
            rating: 4.8,
            capacity: '2 Guests',
            bed: 'King Comfort Bed',
            size: '340 sq ft',
            image: 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=800&q=80',
            amenities: ['High-Speed 500 Mbps Wi-Fi', 'City Skyline View', 'Rain Shower & Marble Vanity', '55" 4K Smart TV']
        },
        {
            room_number: 102,
            name: 'Standard Room (Garden Terrace)',
            type: 'Standard Room',
            price: 2500,
            original_price: 3200,
            badge: 'Quiet Zone',
            rating: 4.7,
            capacity: '2 Guests',
            bed: 'Queen Twin Beds',
            size: '350 sq ft',
            image: 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80',
            amenities: ['Complimentary 500 Mbps Wi-Fi', 'Garden Patio Walkout', 'Work Desk & Ergonomic Chair', 'Organic Herbal Toiletries']
        },
        {
            room_number: 201,
            name: 'Deluxe Room (Ocean Panorama)',
            type: 'Deluxe Room',
            price: 4000,
            original_price: 5200,
            badge: 'Most Popular',
            rating: 4.9,
            capacity: '2 Adults + 1 Child',
            bed: 'Super King Velvet Bed',
            size: '480 sq ft',
            image: 'https://images.unsplash.com/photo-1591088398332-8a7791972843?auto=format&fit=crop&w=800&q=80',
            amenities: ['Private Sunset Balcony', 'Deep Marble Soaking Tub', 'Complimentary Buffet Breakfast', 'Nespresso Atelier Machine']
        },
        {
            room_number: 202,
            name: 'Deluxe Room (Skyline Bay)',
            type: 'Deluxe Room',
            price: 4000,
            original_price: 5200,
            badge: 'Bestseller',
            rating: 4.9,
            capacity: '2 Adults + 1 Child',
            bed: 'California Super King',
            size: '490 sq ft',
            image: 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=800&q=80',
            amenities: ['Glass Bay Window with Daybed', 'Free-Standing Bathtub & Walk-in Shower', 'Complimentary Breakfast', 'Bose Surround Sound']
        },
        {
            room_number: 301,
            name: 'The Imperial Suite (Rooftop Level)',
            type: 'Presidential Suite',
            price: 7000,
            original_price: 9500,
            badge: 'Ultra Luxury',
            rating: 5.0,
            capacity: '4 Adults',
            bed: '2 Master Suites',
            size: '950 sq ft',
            image: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80',
            amenities: ['Private Hydrotherapy Jacuzzi', 'Dedicated 24/7 Butler Service', 'Executive VIP Club Access', 'Limousine Airport Transfer']
        },
        {
            room_number: 302,
            name: 'The Presidential Suite (Penthouse Corner)',
            type: 'Presidential Suite',
            price: 7000,
            original_price: 9500,
            badge: 'Top Tier',
            rating: 5.0,
            capacity: '4 Adults',
            bed: '2 Master Suites',
            size: '1,100 sq ft',
            image: 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=800&q=80',
            amenities: ['Expansive Dining Salon for 8', 'Private Steam Sauna & Rain Chamber', 'Complimentary Dining in Aura', 'VIP Helicopter Pad Access']
        }
    ];

    const facilities = [
        {
            name: 'Aura Fine Dining & Lounge',
            category: 'Gastronomy',
            description: 'Michelin-inspired world cuisine and handcrafted cocktails in an ambient panoramic setting.',
            timing: '7:00 AM – 10:00 PM',
            icon: 'fa-utensils',
            tag: 'Signature',
            image: 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80'
        },
        {
            name: 'Rooftop Heated Infinity Pool',
            category: 'Wellness',
            description: 'Temperature-controlled skyline pool offering breathtaking sunset vistas and poolside cabanas.',
            timing: '6:00 AM – 9:00 PM',
            icon: 'fa-water-ladder',
            tag: 'Scenic View',
            image: 'https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=800&q=80'
        },
        {
            name: 'TechnoGym Wellness Club',
            category: 'Fitness',
            description: '24/7 high-performance cardio, free weights, and on-demand personal concierge coaching.',
            timing: 'Open 24 Hours',
            icon: 'fa-dumbbell',
            tag: '24/7 Access',
            image: 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=800&q=80'
        },
        {
            name: 'The Imperial Ayurveda & Spa',
            category: 'Rejuvenation',
            description: 'Holistic botanical massages, Turkish hammam baths, and restorative aromatherapy treatments.',
            timing: '8:00 AM – 8:00 PM',
            icon: 'fa-spa',
            tag: 'Luxury Care',
            image: 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=800&q=80'
        },
        {
            name: 'Valet & Tesla Superchargers',
            category: 'Convenience',
            description: 'Complimentary 24/7 white-glove valet parking and universal high-speed EV charging stations.',
            timing: '24/7 Available',
            icon: 'fa-car-side',
            tag: 'Complimentary',
            image: 'https://images.unsplash.com/photo-1506521781263-d8422e82f27a?auto=format&fit=crop&w=800&q=80'
        },
        {
            name: 'The Grand Ballroom & Executive Suites',
            category: 'Events',
            description: 'Acoustically tuned banquet hall with 8K presentation panels for summits and royal banquets.',
            timing: 'On Reservation',
            icon: 'fa-champagne-glasses',
            tag: 'Up to 350 Guests',
            image: 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=800&q=80'
        }
    ];

    // Replace featuredRooms loop on home
    if (html.includes("@foreach($featuredRooms as $room)")) {
        const rendered = rooms.slice(0, 3).map(r => generateRoomCardHtml(r)).join('');
        html = html.replace(/@foreach\(\$featuredRooms as \$room\)[\s\S]*?@endforeach/, rendered);
    }

    // Replace facilities loop on home
    if (html.includes("@foreach($facilities as $facility)")) {
        const rendered = facilities.map(f => generateFacilityCardHtml(f)).join('');
        html = html.replace(/@foreach\(\$facilities as \$facility\)[\s\S]*?@endforeach/, rendered);
    }

    // Replace rooms loop on booking page
    if (html.includes("@foreach($rooms as $room)")) {
        const rendered = rooms.map(r => `
            <div class="col-lg-4 col-md-6 room-card-item" data-type="${r.type.includes('Standard') ? 'Standard' : (r.type.includes('Deluxe') ? 'Deluxe' : 'Suite')}">
                ${generateRoomCardHtml(r)}
            </div>
        `).join('');
        html = html.replace(/@foreach\(\$rooms as \$room\)[\s\S]*?@endforeach/, rendered);
    }

    // Clean remaining Blade expressions
    html = html.replace(/\{\{\s*count\(\$rooms\)\s*\}\}/g, '6');
    html = html.replace(/\{\{\s*date\('Y'\)\s*\}\}/g, '2026');

    // Hotel Info variables
    html = html.replace(/\{\{\s*\$hotelInfo\['name'\]\s*\}\}/g, 'Sunrise Grand Hotel');
    html = html.replace(/\{\{\s*\$hotelInfo\['rating'\]\s*\}\}/g, '5-Star Luxury Heritage');
    html = html.replace(/\{\{\s*\$hotelInfo\['address'\]\s*\}\}/g, '104 Marine Promenade, Golden Bay');
    html = html.replace(/\{\{\s*\$hotelInfo\['phone'\]\s*\}\}/g, '+91 (022) 800-SUNRISE');
    html = html.replace(/\{\{\s*\$hotelInfo\['email'\]\s*\}\}/g, 'concierge@sunrisegrandhotel.com');
    html = html.replace(/\{\{\s*\$hotelInfo\['front_desk'\]\s*\}\}/g, '24/7 Multilingual Front Desk & Dedicated AI Concierge');
    html = html.replace(/\{\{\s*\$hotelInfo\['check_in'\]\s*\}\}/g, '2:00 PM');
    html = html.replace(/\{\{\s*\$hotelInfo\['check_out'\]\s*\}\}/g, '11:00 AM');
    html = html.replace(/\{\{\s*\$hotelInfo\['wifi'\]\['network'\]\s*\}\}/g, 'SunriseGrand_Guest_Ultra');
    html = html.replace(/\{\{\s*\$hotelInfo\['restaurant'\]\['hours'\]\s*\}\}/g, 'Open daily from 7:00 AM to 10:00 PM');
    html = html.replace(/\{\{\s*\$hotelInfo\['breakfast'\]\['hours'\]\s*\}\}/g, 'Served daily from 7:00 AM to 10:00 AM');
    html = html.replace(/\{\{\s*\$hotelInfo\['pool'\]\['hours'\]\s*\}\}/g, 'Swimming pool is open from 6:00 AM to 9:00 PM');
    html = html.replace(/\{\{\s*\$hotelInfo\['gym'\]\['hours'\]\s*\}\}/g, 'Open 24 hours daily with keycard access');

    // Booking Success variables
    html = html.replace(/\{\{\s*\$booking\['booking_id'\]\s*\}\}/g, 'SGH-2026-8942');
    html = html.replace(/\{\{\s*\$booking\['guest_name'\]\s*\}\}/g, 'Alexander Vance');
    html = html.replace(/\{\{\s*\$booking\['room_number'\]\s*\}\}/g, '201');
    html = html.replace(/\{\{\s*\$booking\['room_type'\]\s*\}\}/g, 'Deluxe Room (Ocean Panorama)');
    html = html.replace(/\{\{\s*\$booking\['price'\]\s*\}\}/g, '12,000');
    html = html.replace(/\{\{\s*is_numeric\(\$booking\['price'\]\)[^}]+\}\}/g, '12,000');
    html = html.replace(/\{\{\s*\$booking\['status'\]\s*\}\}/g, 'Confirmed & Guaranteed');
    html = html.replace(/\{\{\s*\$booking\['check_in'\]\s*\}\}/g, 'Oct 12, 2026 (2:00 PM)');
    html = html.replace(/\{\{\s*\$booking\['check_out'\]\s*\}\}/g, 'Oct 15, 2026 (11:00 AM)');

    // Dashboard variables
    html = html.replace(/\{\{\s*\$stats\['total_rooms'\]\s*\}\}/g, '6');
    html = html.replace(/\{\{\s*\$stats\['booked_rooms'\]\s*\}\}/g, '4');
    html = html.replace(/\{\{\s*\$stats\['available_rooms'\]\s*\}\}/g, '2');
    html = html.replace(/\{\{\s*\$stats\['occupancy_rate'\]\s*\}\}/g, '67');
    html = html.replace(/\{\{\s*'₹' \. number_format\(\$stats\['revenue_today'\]\)\s*\}\}/g, '₹37,500');
    html = html.replace(/\{\{\s*number_format\(\$stats\['revenue_month'\]\)\s*\}\}/g, '485,000');
    html = html.replace(/\{\{\s*number_format\(\$stats\['revenue_today'\]\)\s*\}\}/g, '37,500');

    // Dashboard table & recent logs loop replacement
    if (html.includes("@foreach($roomBookings as $room)")) {
        const rows = [
            { number: 101, type: 'Standard Room', guest: 'Marcus Chen', amount: '7,500', dates: 'Oct 10 → Oct 13', channel: 'AI Voice Receptionist', status: 'Occupied', class: 'badge-danger' },
            { number: 102, type: 'Standard Room', guest: 'Available for Booking', amount: '0', dates: '— → —', channel: 'Direct', status: 'Available', class: 'badge-success' },
            { number: 201, type: 'Deluxe Room', guest: 'Alexander Vance', amount: '12,000', dates: 'Oct 12 → Oct 15', channel: 'Web Chat Concierge', status: 'Reserved', class: 'badge-warning' },
            { number: 202, type: 'Deluxe Room', guest: 'Dr. Sophia Al-Mansoor', amount: '20,000', dates: 'Oct 09 → Oct 14', channel: 'AI Voice Receptionist', status: 'Occupied', class: 'badge-danger' },
            { number: 301, type: 'Presidential Suite', guest: 'Lady Evelyn Harrington', amount: '42,000', dates: 'Oct 10 → Oct 16', channel: 'VIP Concierge', status: 'Occupied', class: 'badge-danger' },
            { number: 302, type: 'Presidential Suite', guest: 'Available for Booking', amount: '0', dates: '— → —', channel: 'Direct', status: 'Available', class: 'badge-success' },
        ].map(r => `
            <tr>
                <td class="px-3 fw-bold text-body">
                    <div class="d-flex align-items-center gap-2">
                        <span style="width: 32px; height: 32px; border-radius: 8px; background: var(--color-surface-subtle); display: inline-flex; align-items: center; justify-content: center; border: 1px solid var(--color-border); font-size: 0.85rem; font-weight: 700; color: var(--color-gold);">
                            ${r.number}
                        </span>
                        <span>Room ${r.number}</span>
                    </div>
                </td>
                <td><span class="badge bg-secondary bg-opacity-25 text-body">${r.type}</span></td>
                <td>
                    ${r.status === 'Available' ? '<span class="text-muted fst-italic">— Available —</span>' : `<div class="fw-semibold text-body">${r.guest}</div><div class="small text-muted">₹${r.amount} Guaranteed</div>`}
                </td>
                <td><span class="text-muted small">${r.dates}</span></td>
                <td><span class="small text-body"><i class="fa-solid fa-headset text-gold me-1"></i> ${r.channel}</span></td>
                <td><span class="badge ${r.class}">${r.status}</span></td>
                <td class="text-end px-3">
                    ${r.status === 'Available' ? '<a href="/bookings" class="btn btn-sm btn-gold py-1 px-3" style="font-size: 0.8rem;">Assign</a>' : `<button type="button" class="btn btn-sm btn-luxury-dark py-1 px-2" style="font-size: 0.8rem;" onclick="showToast('info', 'Guest Folio', 'Viewing details for ${r.guest}')"><i class="fa-solid fa-eye"></i> View</button>`}
                </td>
            </tr>
        `).join('');
        html = html.replace(/@foreach\(\$roomBookings as \$room\)[\s\S]*?@endforeach/, rows);
    }

    if (html.includes("@foreach($recentAiInteractions as $item)")) {
        const logs = [
            { guest: 'Room 202 (In-room AI)', time: '3 mins ago', query: 'Requested 2 extra eucalyptus towels and room service dinner menu.', intent: 'Room Service', sentiment: 'Positive (98%)', duration: '18s' },
            { guest: 'Web Visitor (+91 98201xxxxx)', time: '14 mins ago', query: 'Inquired about oceanfront deluxe room availability for Diwali weekend.', intent: 'Reservation Inquiry', sentiment: 'Interested', duration: '42s' },
            { guest: 'Room 301 (Suite Tablet)', time: '32 mins ago', query: 'Scheduled airport luxury Mercedes limousine transfer for 10:30 AM tomorrow.', intent: 'Concierge Logistics', sentiment: 'Delighted', duration: '25s' }
        ].map(item => `
            <div class="p-3 rounded-3 border d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3" style="background-color: var(--color-surface-subtle); border-color: var(--color-border);">
                <div class="d-flex align-items-start gap-3">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--color-gold-light); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="fa-solid fa-microphone text-gold"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold text-body">${item.guest}</span>
                            <span class="text-muted small">• ${item.time}</span>
                            <span class="badge bg-secondary bg-opacity-25 text-body small">${item.intent}</span>
                        </div>
                        <p class="small text-muted mb-0 mt-1" style="line-height: 1.5;">"${item.query}"</p>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3 text-nowrap">
                    <span class="badge-success small"><i class="fa-solid fa-face-smile me-1"></i> ${item.sentiment}</span>
                    <span class="small text-muted"><i class="fa-solid fa-stopwatch me-1"></i> ${item.duration}</span>
                </div>
            </div>
        `).join('');
        html = html.replace(/@foreach\(\$recentAiInteractions as \$item\)[\s\S]*?@endforeach/, logs);
    }

    // Chat Sidebar booking history replacement
    if (html.includes("@forelse($bookingHistory as $history)")) {
        const hist = [
            { room: '201', type: 'Deluxe Room', dates: 'Oct 12 – Oct 15, 2026', status: 'Confirmed', badge: 'badge-success' },
            { room: '301', type: 'Presidential Suite', dates: 'Nov 02 – Nov 05, 2026', status: 'Guaranteed', badge: 'badge-gold' },
            { room: '102', type: 'Standard Room', dates: 'Sep 28 – Sep 30, 2026', status: 'Completed', badge: 'badge-secondary' }
        ].map(h => `
            <div class="p-2 rounded-3 border" style="background-color: var(--color-surface-subtle); border-color: var(--color-border); font-size: 0.82rem;">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="fw-bold text-body">Room ${h.room}</span>
                    <span class="badge ${h.badge}" style="font-size: 0.65rem; padding: 2px 6px;">${h.status}</span>
                </div>
                <div class="text-muted" style="font-size: 0.75rem;">${h.type} • ${h.dates}</div>
            </div>
        `).join('');
        html = html.replace(/@forelse\(\$bookingHistory as \$history\)[\s\S]*?@endforelse/, hist);
    }

    // Chat suggestions replacement
    if (html.includes("@foreach($quickPrompts as $prompt)")) {
        const prompts = [
            { title: 'Check-in Policy', text: 'What time is check-in and check-out?' },
            { title: 'Available Suites', text: 'Are there any deluxe rooms or suites available this weekend?' },
            { title: 'Dining & Breakfast', text: 'What time is breakfast served at Aura Restaurant?' },
            { title: 'Amenities & Pool', text: 'Is the rooftop swimming pool and gym open right now?' }
        ].map(p => `
            <button type="button" class="btn btn-sm btn-luxury-dark text-nowrap quick-prompt-chip py-1 px-3" data-prompt="${p.text}" style="font-size: 0.8rem; border-radius: var(--radius-full);">
                ${p.title}
            </button>
        `).join('');
        html = html.replace(/@foreach\(\$quickPrompts as \$prompt\)[\s\S]*?@endforeach/, prompts);
    }

    // Chat initial messages replacement
    if (html.includes("@foreach($initialMessages as $msg)")) {
        const initMsg = `
            <div class="chat-bubble-ai">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 28px; height: 28px; border-radius: 50%; background: var(--color-gold); display: flex; align-items: center; justify-content: center; color: #0F172A; font-size: 0.8rem;">
                            <i class="fa-solid fa-robot"></i>
                        </div>
                        <span class="fw-bold" style="font-size: 0.88rem; color: var(--color-text-main);">Aria • Senior AI Receptionist</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn-audio-speak" style="background: none; border: none; color: var(--color-gold); cursor: pointer;" title="Listen to Aria voice" onclick="speakText('Good%20morning%20and%20welcome%20to%20Sunrise%20Grand%20Hotel.')">
                            <i class="fa-solid fa-volume-high"></i>
                        </button>
                        <span class="text-muted" style="font-size: 0.75rem;">10:00 AM</span>
                    </div>
                </div>
                <div style="line-height: 1.6; font-size: 0.95rem;">
                    Good morning and a warm welcome to <strong>Sunrise Grand Hotel</strong>. I am <strong>Aria</strong>, your personal AI Concierge and Voice Receptionist.<br><br>Whether you need to reserve a luxury suite, inquire about our Michelin-inspired dining, or schedule airport transfers, I am at your service. How may I assist you today?
                </div>
            </div>
        `;
        html = html.replace(/@foreach\(\$initialMessages as \$msg\)[\s\S]*?@endforeach/, initMsg);
    }

    return html;
}

function generateRoomCardHtml(room) {
    return `
    <div class="luxury-card h-100 d-flex flex-column position-relative">
        <div class="position-relative overflow-hidden" style="height: 240px; background-color: #0F172A;">
            <img src="${room.image}" alt="${room.name}" class="w-100 h-100 object-fit-cover" loading="lazy">
            <div class="position-absolute top-0 start-0 m-3 d-flex flex-column gap-1">
                <span class="badge-gold"><i class="fa-solid fa-crown"></i> ${room.type}</span>
                ${room.badge ? `<span class="badge-success">${room.badge}</span>` : ''}
            </div>
            <div class="position-absolute bottom-0 end-0 m-3 px-3 py-1 rounded-pill" style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(8px); border: 1px solid var(--color-border-gold); color: #FFFFFF; font-size: 0.8rem;">
                <i class="fa-solid fa-star text-gold"></i> ${room.rating}
            </div>
        </div>
        <div class="p-4 d-flex flex-column flex-grow-1">
            <div class="d-flex align-items-baseline justify-content-between mb-2">
                <h4 class="mb-0" style="font-size: 1.25rem;">${room.name}</h4>
                ${room.room_number ? `<span class="badge bg-secondary bg-opacity-25 text-body small">Room #${room.room_number}</span>` : ''}
            </div>
            <div class="d-flex align-items-center gap-3 text-muted small mb-3">
                <span><i class="fa-solid fa-user-group text-gold me-1"></i> ${room.capacity}</span>
                <span>•</span>
                <span><i class="fa-solid fa-bed text-gold me-1"></i> ${room.bed}</span>
                <span>•</span>
                <span><i class="fa-solid fa-expand text-gold me-1"></i> ${room.size}</span>
            </div>
            <div class="mb-3 p-3 rounded-3" style="background-color: var(--color-surface-subtle); border: 1px solid var(--color-border);">
                <div class="small text-muted">Nightly Rate</div>
                <div class="d-flex align-items-baseline gap-2">
                    <span class="text-gold fw-bold" style="font-size: 1.6rem; font-family: var(--font-heading);">
                        ₹${Number(room.price).toLocaleString('en-IN')}
                    </span>
                    <span class="small text-muted">/ night + taxes</span>
                    ${room.original_price ? `<span class="small text-decoration-line-through text-muted ms-auto">₹${Number(room.original_price).toLocaleString('en-IN')}</span>` : ''}
                </div>
            </div>
            <div class="mb-4 flex-grow-1">
                <div class="small fw-bold text-uppercase text-muted mb-2" style="letter-spacing: 0.05em; font-size: 0.75rem;">
                    Signature Inclusions
                </div>
                <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small">
                    ${room.amenities.map(a => `<li class="d-flex align-items-center gap-2 text-body"><i class="fa-solid fa-check text-gold" style="font-size: 0.8rem;"></i><span>${a}</span></li>`).join('')}
                </ul>
            </div>
            <div class="mt-auto d-flex gap-2">
                <button type="button" class="btn-gold flex-grow-1 justify-content-center btn-book-room" data-room-number="${room.room_number || '201'}" data-room-type="${room.name}" data-room-price="${room.price}">
                    <i class="fa-solid fa-calendar-check"></i> <span>Book Now</span>
                </button>
                <a href="/chat" class="btn btn-luxury-dark" title="Ask AI Receptionist about this room">
                    <i class="fa-solid fa-headset text-gold"></i>
                </a>
            </div>
        </div>
    </div>`;
}

function generateFacilityCardHtml(f) {
    return `
    <div class="luxury-card h-100 d-flex flex-column">
        <div class="position-relative overflow-hidden" style="height: 200px; background-color: #0F172A;">
            <img src="${f.image}" alt="${f.name}" class="w-100 h-100 object-fit-cover" loading="lazy">
            <div class="position-absolute top-0 end-0 m-3">
                <span class="badge-gold">${f.category}</span>
            </div>
            <div class="position-absolute bottom-0 start-0 m-3 px-3 py-1 rounded-pill" style="background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(8px); border: 1px solid var(--color-border-gold); color: #FFFFFF; font-size: 0.78rem;">
                <i class="fa-solid fa-clock text-gold me-1"></i> ${f.timing}
            </div>
        </div>
        <div class="p-4 d-flex flex-column flex-grow-1">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div style="width: 32px; height: 32px; border-radius: 8px; background: var(--color-surface-subtle); display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid ${f.icon} text-gold" style="font-size: 0.95rem;"></i>
                </div>
                <h5 class="mb-0" style="font-size: 1.15rem;">${f.name}</h5>
            </div>
            <p class="text-muted small mb-4 flex-grow-1" style="line-height: 1.6;">${f.description}</p>
            <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                <span class="badge bg-secondary bg-opacity-25 text-body small">${f.tag}</span>
                <a href="/hotel-info" class="small fw-semibold text-gold">Learn Details <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>`;
}

const server = http.createServer((req, res) => {
    const url = new URL(req.url, `http://${req.headers.host}`);
    const pathname = url.pathname;

    // Static assets in public/
    if (pathname.startsWith('/css/') || pathname.startsWith('/js/') || pathname.startsWith('/images/')) {
        const filePath = path.join(__dirname, 'public', pathname);
        if (fs.existsSync(filePath)) {
            const ext = path.extname(filePath);
            const contentType = ext === '.css' ? 'text/css' : (ext === '.js' ? 'text/javascript' : 'application/octet-stream');
            res.writeHead(200, { 'Content-Type': contentType });
            return res.end(fs.readFileSync(filePath));
        }
    }

    // Routes mapping
    let html = '';
    if (pathname === '/') {
        html = renderView('home');
    } else if (pathname === '/chat') {
        html = renderView('chat');
    } else if (pathname === '/hotel-info') {
        html = renderView('hotel-info');
    } else if (pathname === '/bookings') {
        html = renderView('booking');
    } else if (pathname === '/booking-success') {
        html = renderView('booking-success');
    } else if (pathname === '/dashboard') {
        html = renderView('dashboard');
    } else {
        res.writeHead(404, { 'Content-Type': 'text/plain' });
        return res.end('Page not found');
    }

    res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
    res.end(html);
});

server.listen(PORT, '127.0.0.1', () => {
    console.log(`Sunrise Grand Hotel AI preview server running at http://127.0.0.1:${PORT}`);
});
