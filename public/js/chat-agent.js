/**
 * Sunrise Grand Hotel AI - AI Voice & Chat Receptionist Client
 * Designed for seamless connection with Python FastAPI Backend & RAG services.
 */

// =============================================================================
// Backend Integration Configuration
// =============================================================================
// 1st choice: Laravel route (POST /chat/message) which proxies to FastAPI.
// 2nd choice: FastAPI directly - used by the Node preview server (npm run dev),
//             where Laravel routes don't exist.
// 3rd choice: the built-in demo answers below, if both are offline.
const LARAVEL_CHAT_URL = '/chat/message';
const FASTAPI_BASE_URL = 'http://127.0.0.1:8001';

// State management
let isListening = false;
let speechRecognitionInstance = null;
let conversationHistory = [];
let aiSessionId = null;      // keeps the AI's memory of this conversation
let offlineNoticeShown = false;

document.addEventListener('DOMContentLoaded', () => {
    initChatInterface();
    initSpeechRecognition();
    initQuickPrompts();
    initSidebarToggle();
});

/* ==========================================================================
   1. Chat Interface & Messaging Logic
   ========================================================================== */
function initChatInterface() {
    const chatForm = document.getElementById('chatForm');
    const chatInput = document.getElementById('chatInput');
    const sendBtn = document.getElementById('sendChatBtn');
    const micBtn = document.getElementById('micToggleBtn');
    const newChatBtn = document.getElementById('newChatBtn');

    if (!chatInput) return;

    // Auto-resize input
    chatInput.addEventListener('input', () => {
        chatInput.style.height = 'auto';
        chatInput.style.height = Math.min(chatInput.scrollHeight, 120) + 'px';
    });

    // Handle Enter key (Shift+Enter for newline)
    chatInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            handleUserSubmit();
        }
    });

    if (chatForm) {
        chatForm.addEventListener('submit', (e) => {
            e.preventDefault();
            handleUserSubmit();
        });
    }

    if (micBtn) {
        micBtn.addEventListener('click', toggleMicrophone);
    }

    if (newChatBtn) {
        newChatBtn.addEventListener('click', startNewConversation);
    }
}

/**
 * Handle submission of user message
 */
function handleUserSubmit() {
    const chatInput = document.getElementById('chatInput');
    const text = chatInput.value.trim();
    if (!text) return;

    // 1. Render User message on right
    appendMessage('user', text);
    chatInput.value = '';
    chatInput.style.height = 'auto';

    // 2. Show AI typing animation
    showTypingIndicator();

    // 3. Dispatch message to Python FastAPI backend or realistic simulated AI engine
    processUserMessage(text);
}

/**
 * Error from a backend that is running but refused the request
 * (e.g. Laravel is up but the Python API is offline). Not retried elsewhere.
 */
class BackendError extends Error {}

/**
 * Sends message to the AI backend; falls back to demo answers if it is offline.
 */
async function processUserMessage(userQuery) {
    conversationHistory.push({ role: 'user', text: userQuery });

    try {
        const reply = await sendToAiBackend(userQuery);
        aiSessionId = reply.sessionId || aiSessionId;

        hideTypingIndicator();
        appendMessage('ai', reply.text, reply.audioUrl);
        if (reply.booking) {
            appendBookingConfirmation(reply.booking);
        }
        conversationHistory.push({ role: 'ai', text: reply.text });

    } catch (err) {
        hideTypingIndicator();

        if (err instanceof BackendError) {
            appendMessage('ai', err.message);
            return;
        }

        console.warn('AI backend offline, using demo answers:', err);
        if (!offlineNoticeShown && window.showToast) {
            showToast('info', 'Demo mode', 'AI backend is offline - showing sample answers.');
            offlineNoticeShown = true;
        }
        const fallback = generateRealisticHotelResponse(userQuery);
        appendMessage('ai', fallback.text, null, fallback.action);
    }
}

/**
 * Try Laravel first, then FastAPI directly. Returns {text, booking, sessionId, audioUrl}.
 */
async function sendToAiBackend(message) {
    const payload = JSON.stringify({ message, session_id: aiSessionId });

    // 1. Laravel proxy (normal app)
    let laravelResponse = null;
    try {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
        laravelResponse = await fetch(LARAVEL_CHAT_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: payload
        });
    } catch (e) {
        laravelResponse = null; // network error - try FastAPI directly
    }

    if (laravelResponse) {
        const isJson = (laravelResponse.headers.get('content-type') || '').includes('application/json');
        if (isJson) {
            const data = await laravelResponse.json();
            if (laravelResponse.ok && data.status === 'success') {
                return { text: data.reply, booking: data.booking, sessionId: data.session_id, audioUrl: data.audio_url };
            }
            throw new BackendError(data.reply || data.message || 'Sorry, something went wrong. Please try again.');
        }
        // Non-JSON (e.g. the preview server's 404 page) means there is no Laravel - fall through.
    }

    // 2. FastAPI directly (Node preview server)
    const response = await fetch(`${FASTAPI_BASE_URL}/chat`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: payload
    });
    if (!response.ok) {
        throw new BackendError('Sorry, I could not process that. Please try again.');
    }
    const data = await response.json();
    return { text: data.response, booking: data.booking, sessionId: data.session_id, audioUrl: null };
}

/**
 * Show a booking confirmation card under the AI reply.
 */
function appendBookingConfirmation(booking) {
    const messagesArea = document.getElementById('chatMessagesArea');
    if (!messagesArea) return;

    const price = Number(booking.price || 0).toLocaleString('en-IN');
    const dates = booking.check_in
        ? `${escapeHtml(booking.check_in)} → ${escapeHtml(booking.check_out || '')}`
        : 'Dates to be confirmed at the front desk';

    const card = document.createElement('div');
    card.className = 'chat-bubble-ai';
    card.style.borderLeft = '4px solid var(--color-gold)';
    card.innerHTML = `
        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.6rem;">
            <i class="fa-solid fa-circle-check" style="color: #22C55E;"></i>
            <strong>Booking Confirmed</strong>
            <span class="badge-success" style="margin-left: auto; font-size: 0.7rem; padding: 2px 8px;">${escapeHtml(booking.booking_id)}</span>
        </div>
        <div style="display: grid; grid-template-columns: auto 1fr; gap: 0.25rem 1rem; font-size: 0.9rem;">
            <span style="opacity: 0.7;">Guest</span><span>${escapeHtml(booking.customer)}</span>
            <span style="opacity: 0.7;">Room</span><span>${escapeHtml(String(booking.room))} • ${escapeHtml(booking.type)}</span>
            <span style="opacity: 0.7;">Rate</span><span>₹${price} / night</span>
            <span style="opacity: 0.7;">Dates</span><span>${dates}</span>
        </div>
    `;

    messagesArea.appendChild(card);
    messagesArea.scrollTop = messagesArea.scrollHeight;

    if (window.showToast) {
        showToast('gold', 'Booking Confirmed', `Room ${booking.room} reserved for ${booking.customer}.`);
    }
}

/**
 * Domain-specific realistic answers matching data/hotel_info.json and bookings.json
 */
function generateRealisticHotelResponse(query) {
    const q = query.toLowerCase();

    if (q.includes('check in') || q.includes('check-in')) {
        return {
            text: "Standard check-in begins at **2:00 PM**. If you arrive early, our concierge will securely store your luggage and you are welcome to enjoy the Aura Lounge or rooftop infinity pool."
        };
    }
    if (q.includes('check out') || q.includes('check-out')) {
        return {
            text: "Check-out time is at **11:00 AM**. Late check-out until 1:00 PM is complimentary for our Club and Suite guests, subject to availability."
        };
    }
    if (q.includes('wifi') || q.includes('wi-fi') || q.includes('internet')) {
        return {
            text: "Complimentary ultra-high-speed Wi-Fi (**500 Mbps Dedicated Fiber**) is available throughout the hotel. Connect to network **'SunriseGrand_Guest'** without any password required."
        };
    }
    if (q.includes('restaurant') || q.includes('dinner') || q.includes('lunch') || q.includes('eat')) {
        return {
            text: "Our signature **Aura Fine Dining & Lounge** is open daily from **7:00 AM to 10:00 PM**. Would you like me to reserve a romantic oceanfront table for you tonight?",
            action: { label: 'Explore Dining & Menus', url: '/hotel-info#restaurant' }
        };
    }
    if (q.includes('breakfast') || q.includes('morning buffet')) {
        return {
            text: "The Imperial Breakfast Buffet is served daily from **7:00 AM to 10:00 AM** at Aura Restaurant. It is complimentary for all Deluxe and Suite reservations."
        };
    }
    if (q.includes('gym') || q.includes('fitness') || q.includes('workout')) {
        return {
            text: "Our **TechnoGym Fitness Center** is accessible **24 hours daily** using your digital room key. Complimentary eucalyptus towels and detox fruit waters are provided."
        };
    }
    if (q.includes('pool') || q.includes('swimming')) {
        return {
            text: "The rooftop **Heated Infinity Pool** is open from **6:00 AM to 9:00 PM**. Sunset cocktails and refreshing artisanal smoothies are served at poolside cabanas."
        };
    }
    if (q.includes('parking') || q.includes('valet') || q.includes('car')) {
        return {
            text: "Complimentary white-glove **Valet Parking** is provided 24/7 for all our residents. We also offer 6 Tesla Supercharger stalls in our secure covered garage."
        };
    }
    if (q.includes('book') || q.includes('room') || q.includes('suite') || q.includes('price') || q.includes('reserve')) {
        return {
            text: "We currently have **Standard Rooms (₹2,500/night)**, **Deluxe Ocean Rooms (₹4,000/night)**, and our exquisite **Presidential Suites (₹7,000/night)** available for your dates. Would you like to proceed with a direct reservation?",
            action: { label: 'View Available Rooms', url: '/bookings' }
        };
    }
    if (q.includes('hello') || q.includes('hi') || q.includes('hey')) {
        return {
            text: "Hello! It is a pleasure to welcome you to **Sunrise Grand Hotel**. I am Aria, your AI Receptionist. How may I make your stay memorable today?"
        };
    }

    return {
        text: "Thank you for asking. As the Sunrise Grand Hotel AI Receptionist, I can assist you with room reservations, dining bookings, pool and fitness hours, and express checkout. How may I best assist your itinerary?"
    };
}

/**
 * Append message bubble to chat DOM
 */
function appendMessage(sender, text, audioUrl = null, action = null) {
    const messagesArea = document.getElementById('chatMessagesArea');
    if (!messagesArea) return;

    const timeString = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

    const messageDiv = document.createElement('div');
    messageDiv.className = sender === 'user' ? 'chat-bubble-user' : 'chat-bubble-ai';

    let formattedText = escapeHtml(text)
        .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
        .replace(/\n/g, '<br>');

    let actionBtnHtml = '';
    if (action) {
        actionBtnHtml = `
            <div style="margin-top: 0.85rem;">
                <a href="${action.url}" class="btn-gold" style="padding: 0.4rem 1rem; font-size: 0.85rem;">
                    <i class="fa-solid fa-arrow-right"></i> ${action.label}
                </a>
            </div>
        `;
    }

    let audioWaveHtml = '';
    if (sender === 'ai') {
        audioWaveHtml = `
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <div style="width: 26px; height: 26px; border-radius: 50%; background: var(--color-gold); display: flex; align-items: center; justify-content: center; color: #0F172A; font-size: 0.75rem;">
                        <i class="fa-solid fa-robot"></i>
                    </div>
                    <span style="font-weight: 700; font-size: 0.85rem; color: var(--color-text-main);">Aria • AI Concierge</span>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <button type="button" class="btn-audio-speak" style="background: none; border: none; color: var(--color-gold); cursor: pointer; font-size: 0.9rem;" title="Listen to AI voice" onclick="speakText('${encodeURIComponent(text)}')">
                        <i class="fa-solid fa-volume-high"></i>
                    </button>
                    <span style="font-size: 0.75rem; color: var(--color-text-light);">${timeString}</span>
                </div>
            </div>
        `;
    } else {
        audioWaveHtml = `
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.35rem;">
                <span style="font-weight: 600; font-size: 0.8rem; opacity: 0.85;">You</span>
                <span style="font-size: 0.75rem; opacity: 0.7;">${timeString}</span>
            </div>
        `;
    }

    messageDiv.innerHTML = `
        ${audioWaveHtml}
        <div style="line-height: 1.6; font-size: 0.95rem;">${formattedText}</div>
        ${actionBtnHtml}
    `;

    messagesArea.appendChild(messageDiv);
    messagesArea.scrollTop = messagesArea.scrollHeight;
}

/**
 * Show typing indicator
 */
function showTypingIndicator() {
    hideTypingIndicator();
    const messagesArea = document.getElementById('chatMessagesArea');
    if (!messagesArea) return;

    const typingDiv = document.createElement('div');
    typingDiv.id = 'typingIndicator';
    typingDiv.className = 'chat-bubble-ai';
    typingDiv.innerHTML = `
        <div style="display: flex; align-items: center; gap: 0.6rem;">
            <div class="typing-indicator">
                <span class="typing-dot"></span>
                <span class="typing-dot"></span>
                <span class="typing-dot"></span>
            </div>
            <span style="font-size: 0.85rem; color: var(--color-text-muted);">Aria is reviewing hotel knowledge...</span>
        </div>
    `;

    messagesArea.appendChild(typingDiv);
    messagesArea.scrollTop = messagesArea.scrollHeight;
}

function hideTypingIndicator() {
    const typing = document.getElementById('typingIndicator');
    if (typing) typing.remove();
}

/* ==========================================================================
   2. Voice & Microphone Management (FastAPI / Web Speech API)
   ========================================================================== */
function initSpeechRecognition() {
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (!SpeechRecognition) {
        console.warn('Web Speech API is not supported in this browser.');
        return;
    }

    speechRecognitionInstance = new SpeechRecognition();
    speechRecognitionInstance.continuous = false;
    speechRecognitionInstance.interimResults = false;
    speechRecognitionInstance.lang = 'en-US';

    speechRecognitionInstance.onstart = () => {
        isListening = true;
        updateMicUi(true);
        if (window.showToast) {
            showToast('gold', 'Listening to Voice', 'Speak clearly. The AI Receptionist is listening...');
        }
    };

    speechRecognitionInstance.onresult = (event) => {
        const transcript = event.results[0][0].transcript;
        const chatInput = document.getElementById('chatInput');
        if (chatInput && transcript) {
            chatInput.value = transcript;
            handleUserSubmit();
        }
    };

    speechRecognitionInstance.onerror = (event) => {
        console.warn('Speech recognition error:', event.error);
        isListening = false;
        updateMicUi(false);
    };

    speechRecognitionInstance.onend = () => {
        isListening = false;
        updateMicUi(false);
    };
}

function toggleMicrophone() {
    if (!speechRecognitionInstance) {
        // Fallback simulation if browser doesn't permit mic
        simulateVoiceInput();
        return;
    }

    if (isListening) {
        speechRecognitionInstance.stop();
    } else {
        try {
            speechRecognitionInstance.start();
        } catch (e) {
            simulateVoiceInput();
        }
    }
}

function simulateVoiceInput() {
    const micBtn = document.getElementById('micToggleBtn');
    if (!micBtn) return;

    micBtn.classList.add('listening');
    if (window.showToast) {
        showToast('gold', 'Voice Simulation Activated', 'Recording simulated audio query for AI receptionist...');
    }

    setTimeout(() => {
        micBtn.classList.remove('listening');
        const samplePrompts = [
            "What time is check-out tomorrow?",
            "Are there any suites with an ocean view available?",
            "Can I have breakfast delivered to my room?",
            "What are the swimming pool hours?"
        ];
        const randomPrompt = samplePrompts[Math.floor(Math.random() * samplePrompts.length)];
        const chatInput = document.getElementById('chatInput');
        if (chatInput) {
            chatInput.value = randomPrompt;
            handleUserSubmit();
        }
    }, 2200);
}

function updateMicUi(listening) {
    const micBtn = document.getElementById('micToggleBtn');
    const voiceStatusPill = document.getElementById('voiceStatusPill');

    if (micBtn) {
        if (listening) {
            micBtn.classList.add('listening');
        } else {
            micBtn.classList.remove('listening');
        }
    }

    if (voiceStatusPill) {
        if (listening) {
            voiceStatusPill.innerHTML = `
                <div class="audio-visualizer-wave">
                    <span></span><span></span><span></span><span></span><span></span>
                </div>
                <span style="font-weight: 600; color: #EF4444;">Listening...</span>
            `;
        } else {
            voiceStatusPill.innerHTML = `
                <span class="badge-gold"><i class="fa-solid fa-microphone"></i> Voice Ready</span>
            `;
        }
    }
}

/**
 * Text to speech synthesizer helper
 */
window.speakText = function(encodedText) {
    const text = decodeURIComponent(encodedText).replace(/\*\*/g, '');
    if ('speechSynthesis' in window) {
        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.rate = 1.0;
        utterance.pitch = 1.05;
        // Use realistic feminine/warm concierge voice if available
        const voices = window.speechSynthesis.getVoices();
        const preferredVoice = voices.find(v => v.lang.includes('en') && (v.name.includes('Natural') || v.name.includes('Google') || v.name.includes('Samantha')));
        if (preferredVoice) utterance.voice = preferredVoice;
        window.speechSynthesis.speak(utterance);
    }
};

/* ==========================================================================
   3. Quick Prompt Chips & Conversation Starter
   ========================================================================== */
function initQuickPrompts() {
    const chips = document.querySelectorAll('.quick-prompt-chip');
    chips.forEach(chip => {
        chip.addEventListener('click', () => {
            const promptText = chip.getAttribute('data-prompt') || chip.innerText.trim();
            const chatInput = document.getElementById('chatInput');
            if (chatInput) {
                chatInput.value = promptText;
                handleUserSubmit();
            }
        });
    });
}

function startNewConversation() {
    const messagesArea = document.getElementById('chatMessagesArea');
    if (!messagesArea) return;

    messagesArea.innerHTML = '';
    aiSessionId = null;          // start a fresh AI conversation
    conversationHistory = [];
    appendMessage('ai', "New conversation initiated. Welcome back to **Sunrise Grand Hotel**. How may I assist you right now?");
    if (window.showToast) {
        showToast('info', 'New Chat Session', 'Ready for your questions.');
    }
}

/* ==========================================================================
   4. Sidebar Toggle on Mobile & Desktop
   ========================================================================== */
function initSidebarToggle() {
    const toggleBtn = document.getElementById('sidebarToggleBtn');
    const sidebar = document.getElementById('chatSidebar');

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            sidebar.classList.toggle('mobile-open');
        });
    }
}

function escapeHtml(string) {
    const div = document.createElement('div');
    div.innerText = string;
    return div.innerHTML;
}
