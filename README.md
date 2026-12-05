# 🏨 Sunrise Grand Hotel — AI Voice Receptionist

An AI receptionist for a hotel that answers guest questions and books rooms, by voice or chat.
It uses **Retrieval-Augmented Generation (RAG)** over the hotel's own documents, so answers stay grounded in real hotel data. **Gemini function calling** handles room bookings end-to-end.

![Python](https://img.shields.io/badge/Python-3.12+-3776AB?logo=python&logoColor=white)
![FastAPI](https://img.shields.io/badge/FastAPI-009688?logo=fastapi&logoColor=white)
![Gemini](https://img.shields.io/badge/Google%20Gemini-8E75B2?logo=googlegemini&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel%2012-FF2D20?logo=laravel&logoColor=white)
![ChromaDB](https://img.shields.io/badge/ChromaDB-RAG-orange)

---

## ✨ Features

- **Voice receptionist**: speak through the microphone (SpeechRecognition) and hear replies in natural Microsoft Edge neural voices (edge-tts)
- **Web chat**: a Laravel and Blade chat interface with browser voice input
- **RAG knowledge base**: hotel policies, rooms, restaurant and FAQ files are chunked, embedded with Sentence Transformers and stored in ChromaDB
- **Grounded answers**: Gemini answers *only* from the retrieved hotel context and politely says when it doesn't know
- **Tool calling for bookings**: Gemini decides when to check availability or book a room, asks for any missing details (room type, guest name) and confirms with a booking ID
- **Conversation memory**: follow-ups like *"My name is Ravi"* continue the booking
- **REST API**: FastAPI endpoints for chat, rooms and bookings, with auto-generated docs at `/docs`
- **Resilient**: if Gemini is unavailable, the receptionist falls back to basic answers instead of failing
- **Production basics**: central config, rotating log files, input validation, thread-safe atomic JSON writes and offline tests

## 🧰 Tech Stack

| Layer | Technology |
|---|---|
| Backend API | Python 3.12+, FastAPI, Uvicorn, Pydantic |
| LLM | Google Gemini (`google-genai`), function calling |
| RAG | LangChain, ChromaDB, Sentence Transformers (`all-MiniLM-L6-v2`) |
| Voice | SpeechRecognition (speech-to-text), edge-tts (text-to-speech) |
| Frontend | Laravel 12, Blade, Bootstrap 5 |
| Database | JSON files (repository layer ready for MongoDB) |
| Testing | pytest, FastAPI TestClient (Gemini and embeddings mocked) |

## 🏗️ Architecture

```mermaid
flowchart TD
    A[Browser - chat and voice] --> B[Laravel frontend<br/>ChatController / BookingController]
    M[main.py - microphone and speaker] --> R
    B -->|HTTP JSON via HotelAiClient| C[FastAPI backend<br/>api/]
    C --> R[Receptionist pipeline<br/>services/receptionist.py]
    R --> G[RAG search<br/>services/rag.py]
    G --> V[(ChromaDB<br/>vectordb/)]
    R --> L[Gemini LLM<br/>services/llm.py]
    L -->|function call| T[Tools<br/>services/tools.py]
    T --> K[Booking tool<br/>services/booking.py]
    K --> S[Storage layer<br/>services/storage.py]
    S --> J[(data/bookings.json)]
```

**How a message flows:**
1. The guest types or speaks a message in the browser, and Laravel forwards it to FastAPI `POST /chat`.
2. The RAG step retrieves the top matching chunks from ChromaDB.
3. Gemini gets the receptionist prompt, the retrieved context and the conversation history.
4. If the guest wants a room, Gemini calls `book_room`. The tool updates `bookings.json` and Gemini confirms.
5. The reply, plus booking details, goes back to the browser, which shows a confirmation card.

## 📁 Project Structure

```
Hotel-Voice-Agent/
├── api/                    # FastAPI backend
│   ├── main.py             #   app, CORS, logging middleware, error handler
│   ├── routes.py           #   /chat, /rooms, /book, /bookings, /rag/rebuild
│   └── schemas.py          #   request/response models
├── services/               # business logic (shared by API and voice app)
│   ├── receptionist.py     #   pipeline: RAG -> Gemini -> tools, session memory
│   ├── rag.py              #   load, chunk, embed, store, search
│   ├── llm.py              #   prompt + Gemini tool-calling loop
│   ├── tools.py            #   tool definitions Gemini can call
│   ├── booking.py          #   booking tool (book / cancel / list)
│   ├── storage.py          #   JSON repository (swap for MongoDB later)
│   ├── fallback.py         #   offline answers when Gemini is unavailable
│   ├── speech_to_text.py
│   └── text_to_speech.py
├── utils/
│   ├── config.py           # all settings from .env
│   └── logger.py           # console + logs/receptionist.log
├── Knowledge/              # RAG source documents (*.txt)
├── data/                   # bookings.json, hotel_info.json
├── tests/                  # pytest suite (runs offline)
├── app/ resources/ routes/ public/ config/   # Laravel frontend
├── main.py                 # voice receptionist (CLI)
└── requirements.txt
```

## 🚀 Installation

### 1. Python backend

```bash
git clone https://github.com/nandinichenreddy14/Hotel-Voice-Agent.git
cd Hotel-Voice-Agent

python -m venv venv
venv\Scripts\activate            # Windows
# source venv/bin/activate       # macOS / Linux

pip install -r requirements.txt
```

Copy `.env.example` to `.env` and add your Gemini key ([get one here](https://aistudio.google.com/apikey)):

```
GEMINI_API_KEY=your_key_here
```

Build the knowledge base. The first run downloads the embedding model, about 90 MB:

```bash
python -m services.rag
```

Start the API:

```bash
uvicorn api.main:app --reload --port 8001
```

Open **http://127.0.0.1:8001/docs** to try every endpoint.

### 2. Laravel frontend

```bash
composer install
php artisan key:generate
php artisan serve                # http://127.0.0.1:8000
```

Laravel reads `PYTHON_AI_API_URL` from `.env` (default `http://127.0.0.1:8001`).

> **Quick UI preview without PHP:** `npm run dev` serves the pages at http://127.0.0.1:8080, and the chat talks to FastAPI directly.

### 3. Voice receptionist (optional)

```bash
python main.py
```

Speak your question and say "bye" to exit.

### 4. Run tests

```bash
pytest
```

## 🔌 API Reference

| Method | Endpoint | Description |
|---|---|---|
| `POST` | `/chat` | Talk to the receptionist: `{"message": "Book a Deluxe room", "session_id": null}` |
| `DELETE` | `/chat/{session_id}` | Clear a conversation |
| `GET` | `/rooms?available_only=true&room_type=Suite` | List rooms |
| `POST` | `/book` | Book a room: `{"room_type": "Deluxe", "guest_name": "Ravi", "check_in": "2026-12-20", "check_out": "2026-12-22"}` |
| `GET` | `/bookings` | Current bookings |
| `DELETE` | `/bookings/{room_number}` | Cancel a booking |
| `POST` | `/rag/rebuild` | Re-index the knowledge files |
| `GET` | `/health` | Service status |

**Example: booking through chat**

```json
// POST /chat
{ "message": "Book a Deluxe room for Ravi Kumar" }

// Response
{
  "response": "Your Deluxe room 201 is booked, Ravi. The rate is ₹4000 per night and your booking ID is SGH-2026-4F2A.",
  "session_id": "8c1e...",
  "booking": { "booking_id": "SGH-2026-4F2A", "room": 201, "type": "Deluxe", "price": 4000, "customer": "Ravi Kumar" },
  "sources": ["rooms.txt", "hotel_policy.txt"],
  "fallback": false
}
```

## 📸 Screenshots

| Home | AI Chat | Booking |
|---|---|---|
| ![Home](docs/screenshots/home.png) | ![Chat](docs/screenshots/chat.png) | ![Booking](docs/screenshots/booking.png) |

*Add your screenshots to `docs/screenshots/`.*

## 🔮 Future Scope

- **MongoDB**: add a `MongoRoomRepository` in `services/storage.py` (a sketch is in the file)
- **Date-based availability**: book rooms for date ranges instead of a single available flag
- **Streaming voice**: WebSocket audio streaming with Gemini Live for real-time conversation
- **Server-side TTS for the web**: return edge-tts audio from FastAPI to the browser
- **Multilingual support**: Hindi and Telugu guests
- **Admin dashboard**: live stats from `/bookings` instead of sample data
- **Authentication**: protect booking and admin endpoints
- **Deployment**: Docker Compose for Laravel, FastAPI and ChromaDB

## 📄 License

MIT
