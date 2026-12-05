"""
Offline fallback answers.

Why this file exists: this is the keyword-based answer_question() that used to
live in main.py (unused there). It now has a real job - when Gemini is down or
the API key is missing, the receptionist still answers common questions from
data/hotel_info.json instead of failing.
"""

import json
import re
from functools import lru_cache
from typing import Any

from utils.config import settings


@lru_cache(maxsize=1)
def load_hotel_info() -> dict[str, Any]:
    with open(settings.hotel_info_file, "r", encoding="utf-8") as file:
        return json.load(file)


def _has_word(text: str, *words: str) -> bool:
    """Whole-word match, so 'hi' doesn't match 'this'."""
    return any(re.search(rf"\b{re.escape(word)}\b", text) for word in words)


def answer_question(question: str, hotel: dict[str, Any] | None = None) -> str:
    hotel = hotel or load_hotel_info()
    question = question.lower()

    if _has_word(question, "hello", "hi", "hey"):
        return f"Hello! Welcome to {hotel['hotel_name']}. How may I assist you today?"
    if _has_word(question, "thank you", "thanks"):
        return "You're welcome! Is there anything else I can help you with?"
    if _has_word(question, "check in", "check-in", "checkin"):
        return f"Check-in starts at {hotel['check_in']}."
    if _has_word(question, "check out", "check-out", "checkout"):
        return f"Check-out is at {hotel['check_out']}."

    for topic in ("wifi", "restaurant", "gym", "parking", "pool", "breakfast"):
        if _has_word(question, topic) or (topic == "wifi" and _has_word(question, "wi-fi", "internet")):
            return hotel[topic]

    return (
        "I'm sorry, I can't reach our AI assistant right now. "
        "Please contact the front desk for help with that."
    )
