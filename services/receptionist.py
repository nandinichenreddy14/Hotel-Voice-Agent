"""
The receptionist pipeline - one place that both the voice app (main.py) and the
FastAPI backend use, so the logic is never duplicated:

    question -> RAG context -> Gemini (+ tool calling -> booking) -> answer

Why this file exists: before, main.py did its own keyword booking and the API
would have needed a copy of it. Now both call handle_message().
"""

import threading
import uuid
from collections import OrderedDict
from dataclasses import dataclass, field
from typing import Any

from google.genai import types

from services import fallback, rag
from services.llm import LLMError, generate_reply
from utils.config import settings
from utils.logger import get_logger

logger = get_logger(__name__)

MAX_SESSIONS = 500


@dataclass
class ReceptionistReply:
    response: str
    session_id: str
    booking: dict[str, Any] | None = None
    sources: list[str] = field(default_factory=list)
    fallback: bool = False


class ConversationMemory:
    """Short per-session chat history (in memory) so follow-ups like 'my name is Ravi' work."""

    def __init__(self, max_turns: int, max_sessions: int = MAX_SESSIONS):
        self.max_messages = max_turns * 2
        self.max_sessions = max_sessions
        self._sessions: OrderedDict[str, list[types.Content]] = OrderedDict()
        self._lock = threading.Lock()

    def get(self, session_id: str) -> list[types.Content]:
        with self._lock:
            history = self._sessions.get(session_id, [])
            if session_id in self._sessions:
                self._sessions.move_to_end(session_id)
            return list(history)

    def add_turn(self, session_id: str, user_text: str, model_text: str) -> None:
        with self._lock:
            history = self._sessions.setdefault(session_id, [])
            history.append(types.Content(role="user", parts=[types.Part.from_text(text=user_text)]))
            history.append(types.Content(role="model", parts=[types.Part.from_text(text=model_text)]))
            del history[: -self.max_messages]
            self._sessions.move_to_end(session_id)
            while len(self._sessions) > self.max_sessions:
                self._sessions.popitem(last=False)

    def clear(self, session_id: str) -> None:
        with self._lock:
            self._sessions.pop(session_id, None)


memory = ConversationMemory(max_turns=settings.max_history_turns)


def _successful_booking(tool_results: list[dict[str, Any]]) -> dict[str, Any] | None:
    for item in reversed(tool_results):
        if item["name"] == "book_room" and item["result"].get("success"):
            return item["result"]
    return None


def handle_message(message: str, session_id: str | None = None) -> ReceptionistReply:
    """Answer one guest message. Never raises for LLM problems - falls back instead."""
    message = message.strip()
    session_id = session_id or uuid.uuid4().hex

    context, sources = rag.build_context(message)
    history = memory.get(session_id)

    try:
        result = generate_reply(message, context, history)
    except LLMError as exc:
        logger.warning("LLM unavailable (%s) - using offline fallback", exc)
        return ReceptionistReply(
            response=fallback.answer_question(message),
            session_id=session_id,
            sources=sources,
            fallback=True,
        )

    memory.add_turn(session_id, message, result.text)
    booking = _successful_booking(result.tool_results)

    return ReceptionistReply(
        response=result.text,
        session_id=session_id,
        booking=booking,
        sources=sources,
    )
