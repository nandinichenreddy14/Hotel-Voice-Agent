"""
API tests - run with:  pytest

Gemini and the embedding model are replaced with fakes, so the tests run
offline, cost nothing, and never touch your real data/bookings.json.
"""

import dataclasses
import json
import shutil
from pathlib import Path

import pytest
from fastapi.testclient import TestClient
from google.genai import types
from langchain_core.embeddings import DeterministicFakeEmbedding

from services import llm, rag, storage
from utils.config import settings

PROJECT_ROOT = Path(__file__).resolve().parent.parent


# ---------------------------------------------------------------------------
# Fixtures
# ---------------------------------------------------------------------------
@pytest.fixture(autouse=True)
def isolated_env(tmp_path, monkeypatch):
    """Copy bookings.json to a temp folder and use a temp vector DB."""
    bookings = tmp_path / "bookings.json"
    shutil.copy(PROJECT_ROOT / "data" / "bookings.json", bookings)
    monkeypatch.setattr(storage.room_repository, "path", bookings)

    test_settings = dataclasses.replace(settings, vectordb_dir=tmp_path / "vectordb", gemini_api_key="test-key")
    monkeypatch.setattr(rag, "settings", test_settings)
    monkeypatch.setattr(llm, "settings", test_settings)
    rag.set_embeddings(DeterministicFakeEmbedding(size=64))
    yield bookings


@pytest.fixture
def client():
    from api.main import app

    with TestClient(app) as test_client:
        yield test_client


class FakeModels:
    """Returns scripted Gemini responses and records the prompts it received."""

    def __init__(self, responses):
        self.responses = list(responses)
        self.calls = []

    def generate_content(self, model, contents, config=None):
        self.calls.append(contents)
        return self.responses.pop(0)


class FakeClient:
    def __init__(self, responses):
        self.models = FakeModels(responses)


def text_response(text):
    return types.GenerateContentResponse(
        candidates=[types.Candidate(content=types.Content(role="model", parts=[types.Part.from_text(text=text)]))]
    )


def tool_call_response(name, args):
    return types.GenerateContentResponse(
        candidates=[
            types.Candidate(
                content=types.Content(role="model", parts=[types.Part.from_function_call(name=name, args=args)])
            )
        ]
    )


def read_rooms(path):
    return json.loads(Path(path).read_text(encoding="utf-8"))["rooms"]


# ---------------------------------------------------------------------------
# Rooms & bookings
# ---------------------------------------------------------------------------
def test_health(client):
    assert client.get("/health").json()["status"] == "ok"


def test_list_rooms(client):
    rooms = client.get("/rooms").json()["rooms"]
    assert len(rooms) == 6
    assert {r["type"] for r in rooms} == {"Standard", "Deluxe", "Suite"}


def test_book_updates_json(client, isolated_env):
    res = client.post("/book", json={"room_type": "Deluxe Room", "guest_name": "Nandini", "check_in": "2026-12-20", "check_out": "2026-12-22"})
    assert res.status_code == 201
    data = res.json()
    assert data["type"] == "Deluxe" and data["customer"] == "Nandini"
    assert data["booking_id"].startswith("SGH-")

    stored = next(r for r in read_rooms(isolated_env) if r["room"] == data["room"])
    assert stored["available"] is False and stored["check_in"] == "2026-12-20"

    bookings = client.get("/bookings").json()["bookings"]
    assert len(bookings) == 1 and bookings[0]["booking_id"] == data["booking_id"]

    available = client.get("/rooms", params={"available_only": True}).json()["rooms"]
    assert len(available) == 5


def test_book_errors(client):
    assert client.post("/book", json={"room_type": "Penthouse", "guest_name": "A"}).status_code == 400
    assert client.post("/book", json={"room_type": "Suite", "guest_name": ""}).status_code == 422
    bad_dates = {"room_type": "Suite", "guest_name": "A", "check_in": "2026-12-22", "check_out": "2026-12-20"}
    assert client.post("/book", json=bad_dates).status_code == 422

    for _ in range(2):
        assert client.post("/book", json={"room_type": "Standard", "guest_name": "A"}).status_code == 201
    sold_out = client.post("/book", json={"room_type": "Standard", "guest_name": "B"})
    assert sold_out.status_code == 409 and "No Standard rooms" in sold_out.json()["detail"]


def test_cancel_booking(client, isolated_env):
    room = client.post("/book", json={"room_type": "Suite", "guest_name": "A"}).json()["room"]
    assert client.delete(f"/bookings/{room}").status_code == 200
    assert all(r["available"] for r in read_rooms(isolated_env))
    assert client.delete("/bookings/999").status_code == 404


# ---------------------------------------------------------------------------
# Chat: RAG context + tool calling
# ---------------------------------------------------------------------------
def test_chat_uses_rag_context(client, monkeypatch):
    fake = FakeClient([text_response("Check-in is at 2 PM.")])
    monkeypatch.setattr(llm, "get_client", lambda: fake)

    res = client.post("/chat", json={"message": "What time is check-in?"}).json()
    assert res["response"] == "Check-in is at 2 PM."
    assert res["booking"] is None and res["sources"]

    prompt = fake.models.calls[0][-1].parts[0].text
    assert "Hotel Context:" in prompt and "Customer Question:" in prompt
    assert "What time is check-in?" in prompt


def test_chat_books_room_via_tool(client, monkeypatch, isolated_env):
    fake = FakeClient([
        tool_call_response("book_room", {"room_type": "Deluxe", "guest_name": "Ravi Kumar"}),
        text_response("Your Deluxe room is booked."),
    ])
    monkeypatch.setattr(llm, "get_client", lambda: fake)

    res = client.post("/chat", json={"message": "Book a Deluxe room for Ravi Kumar"}).json()
    assert res["response"] == "Your Deluxe room is booked."
    assert res["booking"]["type"] == "Deluxe" and res["booking"]["customer"] == "Ravi Kumar"

    booked = [r for r in read_rooms(isolated_env) if not r["available"]]
    assert len(booked) == 1 and booked[0]["customer"] == "Ravi Kumar"

    # The tool result was sent back to Gemini in the second call.
    second_call = fake.models.calls[1]
    assert second_call[-1].parts[0].function_response.name == "book_room"


def test_chat_remembers_session(client, monkeypatch):
    fake = FakeClient([text_response("May I have your name?"), text_response("Thanks, Ravi.")])
    monkeypatch.setattr(llm, "get_client", lambda: fake)

    first = client.post("/chat", json={"message": "Book a suite"}).json()
    client.post("/chat", json={"message": "Ravi", "session_id": first["session_id"]})

    history = fake.models.calls[1]
    assert len(history) == 3  # previous user + model turn, then the new message
    assert history[0].parts[0].text == "Book a suite"


def test_chat_falls_back_without_gemini(client, monkeypatch):
    def no_client():
        raise llm.LLMError("GEMINI_API_KEY is not set")

    monkeypatch.setattr(llm, "get_client", no_client)
    res = client.post("/chat", json={"message": "Is there a gym?"}).json()
    assert res["fallback"] is True
    assert "24 hours" in res["response"]


def test_chat_validation(client):
    assert client.post("/chat", json={"message": ""}).status_code == 422


# ---------------------------------------------------------------------------
# RAG
# ---------------------------------------------------------------------------
def test_rag_build_and_search():
    db = rag.create_vector_database()
    assert db._collection.count() > 0
    hits = rag.search("restaurant timings", k=3)
    assert len(hits) == 3 and all(h["content"] for h in hits)
    sources = {h["source"] for h in rag.search("anything", k=20)}
    assert "hotel_info.json" in sources and "rooms.txt" in sources
