"""
Voice receptionist (command line).

Listens on the microphone, answers through the shared receptionist pipeline
(RAG + Gemini + booking tool) and speaks the reply with Edge TTS.

For the web app, run the FastAPI backend instead:  uvicorn api.main:app --port 8001
"""

import uuid

from services.fallback import load_hotel_info
from services.receptionist import handle_message
from services.speech_to_text import listen
from services.text_to_speech import speak
from utils.logger import get_logger

logger = get_logger(__name__)

EXIT_WORDS = {"bye", "goodbye", "exit", "quit", "stop"}


def welcome(hotel):
    print("=" * 50)
    print(f"🏨 Welcome to {hotel['hotel_name']}")
    print("🤖 AI Receptionist")
    print("=" * 50)


def respond(text):
    print("\nReceptionist:")
    print(text)
    try:
        speak(text)
    except Exception:
        logger.exception("Text-to-speech failed; reply shown as text only")


def main():
    hotel = load_hotel_info()
    welcome(hotel)

    # One conversation per run, so the receptionist remembers earlier turns
    # (e.g. you say "book a deluxe room", it asks your name, you answer).
    session_id = uuid.uuid4().hex

    while True:
        question = listen()
        if not question.strip():
            print("\nReceptionist: Please ask a question.")
            continue

        if question.lower().strip(" .!") in EXIT_WORDS:
            respond(f"Thank you for visiting {hotel['hotel_name']}. Have a wonderful day!")
            break

        reply = handle_message(question, session_id=session_id)
        respond(reply.response)


if __name__ == "__main__":
    main()
