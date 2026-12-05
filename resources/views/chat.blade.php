@extends('layouts.chat')

@section('title', 'Aria AI Receptionist | Sunrise Grand Hotel AI')

@section('content')

    <!-- 1. Left Sidebar Component (ChatGPT Style) -->
    @include('components.chat-sidebar', ['bookingHistory' => $bookingHistory])

    <!-- 2. Main Chat Area -->
    <main class="chat-main">
        
        <!-- Chat Area Top Sub-Header -->
        <div class="px-3 py-2 border-bottom d-flex align-items-center justify-content-between" style="background-color: var(--color-surface); height: 50px;">
            <div class="d-flex align-items-center gap-2">
                <span class="badge-gold">
                    <i class="fa-solid fa-hotel"></i> Sunrise Grand Knowledge Base
                </span>
                <span class="text-muted d-none d-sm-inline" style="font-size: 0.8rem;">
                    RAG-indexed hotel information & inventory
                </span>
            </div>

            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-luxury-dark py-1 px-2" onclick="window.location.reload()" title="Reset Chat State">
                    <i class="fa-solid fa-arrows-rotate"></i>
                    <span class="d-none d-md-inline ms-1">Refresh</span>
                </button>
                <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-gold py-1 px-3" style="font-size: 0.8rem;">
                    <i class="fa-solid fa-bed"></i> Book a Room
                </a>
            </div>
        </div>

        <!-- Scrollable Messages Stream -->
        <div id="chatMessagesArea" class="chat-messages-area">
            
            <!-- Seeded AI Welcome Message -->
            @foreach($initialMessages as $msg)
                <div class="chat-bubble-ai">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width: 28px; height: 28px; border-radius: 50%; background: var(--color-gold); display: flex; align-items: center; justify-content: center; color: #0F172A; font-size: 0.8rem;">
                                <i class="fa-solid fa-robot"></i>
                            </div>
                            <span class="fw-bold" style="font-size: 0.88rem; color: var(--color-text-main);">Aria • Senior AI Receptionist</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn-audio-speak" style="background: none; border: none; color: var(--color-gold); cursor: pointer;" title="Listen to Aria's voice" onclick="speakText('{{ rawurlencode($msg['text']) }}')">
                                <i class="fa-solid fa-volume-high"></i>
                            </button>
                            <span class="text-muted" style="font-size: 0.75rem;">{{ $msg['time'] ?? 'Just now' }}</span>
                        </div>
                    </div>
                    <div style="line-height: 1.6; font-size: 0.95rem;">
                        {!! nl2br(e($msg['text'])) !!}
                    </div>
                </div>
            @endforeach

        </div>

        <!-- Chat Input & Quick Suggestions Footer -->
        <div class="chat-input-container">
            
            <!-- Quick Chips Carousel -->
            <div class="d-flex align-items-center gap-2 overflow-x-auto pb-2 mb-2" style="scrollbar-width: none;">
                <span class="small text-muted text-nowrap" style="font-size: 0.75rem;"><i class="fa-solid fa-lightbulb text-gold me-1"></i> Suggested:</span>
                @foreach($quickPrompts as $prompt)
                    <button type="button" class="btn btn-sm btn-luxury-dark text-nowrap quick-prompt-chip py-1 px-3" data-prompt="{{ $prompt['text'] }}" style="font-size: 0.8rem; border-radius: var(--radius-full);">
                        {{ $prompt['title'] }}
                    </button>
                @endforeach
            </div>

            <!-- ChatGPT Styled Input Box -->
            <form id="chatForm">
                @csrf
                <!-- ================================================================= -->
                <!-- TODO: Connect Python AI API here (FastAPI POST /chat or WebSocket) -->
                <!-- TODO: Call RAG API (vectordb query)                              -->
                <!-- TODO: Fetch booking data                                         -->
                <!-- ================================================================= -->
                <div class="chat-input-box">
                    
                    <!-- Microphone Voice Toggle Button -->
                    <button type="button" id="micToggleBtn" class="btn-mic" title="Speak to Voice Receptionist">
                        <i class="fa-solid fa-microphone"></i>
                    </button>

                    <!-- Textarea Message Input -->
                    <textarea id="chatInput" 
                              class="chat-input-field" 
                              placeholder="Ask Aria anything or speak (e.g. check-out times, breakfast, room booking)..." 
                              rows="1"></textarea>

                    <!-- Send Button -->
                    <button type="submit" id="sendChatBtn" class="btn-gold" style="width: 40px; height: 40px; border-radius: 50%; padding: 0; display: flex; align-items: center; justify-content: center;" title="Send Message">
                        <i class="fa-solid fa-arrow-up"></i>
                    </button>
                </div>
            </form>

            <div class="d-flex align-items-center justify-content-between mt-2 px-2 text-muted" style="font-size: 0.72rem;">
                <div>
                    <i class="fa-solid fa-shield-halved text-gold me-1"></i> Aria AI Receptionist v2.4 • Connected to Sunrise Grand Knowledge Base
                </div>
                <div>
                    Shift + Enter for new line
                </div>
            </div>

        </div>

    </main>

    <!-- Settings Modal -->
    <div class="modal fade" id="chatSettingsModal" tabindex="-1" aria-labelledby="chatSettingsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content luxury-card border-0">
                <div class="modal-header border-bottom p-3">
                    <h5 class="modal-title" id="chatSettingsModalLabel">
                        <i class="fa-solid fa-sliders text-gold me-2"></i> Voice Receptionist Preferences
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 d-flex flex-column gap-3">
                    
                    <div>
                        <label class="form-label small fw-bold">Voice Model / Persona</label>
                        <select class="form-select">
                            <option selected>Aria – 5-Star British Hospitality (Default)</option>
                            <option>Julian – Executive Concierge</option>
                            <option>Elena – Multilingual International Hostess</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label small fw-bold">Speech Recognition Engine</label>
                        <select class="form-select">
                            <option selected>Browser Web Speech API + High-Accuracy Dictation</option>
                            <option>FastAPI Whisper / Speech-to-Text WebSocket</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label small fw-bold">Backend API Gateway</label>
                        <input type="text" class="form-control" value="http://127.0.0.1:8000 (Python FastAPI)" readonly>
                        <div class="form-text small">
                            // TODO: Connect Python AI API here
                        </div>
                    </div>

                    <div class="form-check form-switch pt-2">
                        <input class="form-check-input" type="checkbox" id="autoSpeakSwitch" checked>
                        <label class="form-check-label small fw-bold" for="autoSpeakSwitch">
                            Read AI responses aloud automatically (TTS)
                        </label>
                    </div>

                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-luxury-dark" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn-gold" data-bs-dismiss="modal" onclick="showToast('success', 'Preferences Saved', 'AI voice concierge settings updated.')">
                        Save Preferences
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection
