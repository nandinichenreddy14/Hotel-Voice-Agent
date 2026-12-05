"""
Tools Gemini can call (function calling).

Why this file exists: it keeps the tool definitions (what Gemini sees) next to
the code that runs them, separate from prompt/LLM code. Adding a new tool means
adding one declaration and one handler here.

The handlers only wrap services.booking - booking logic is not duplicated.
"""

from typing import Any, Callable

from google.genai import types

from services import booking
from utils.logger import get_logger

logger = get_logger(__name__)


# ---------------------------------------------------------------------------
# Declarations (the schema Gemini reads)
# ---------------------------------------------------------------------------
CHECK_AVAILABILITY = types.FunctionDeclaration(
    name="check_room_availability",
    description=(
        "List rooms that are currently available, with price per night. "
        "Use before booking or when the guest asks what is available."
    ),
    parameters_json_schema={
        "type": "object",
        "properties": {
            "room_type": {
                "type": "string",
                "enum": list(booking.ROOM_TYPES),
                "description": "Optional room type filter.",
            }
        },
    },
)

BOOK_ROOM = types.FunctionDeclaration(
    name="book_room",
    description=(
        "Book a hotel room. Only call this when the guest clearly wants to book "
        "AND has given both the room type and their name."
    ),
    parameters_json_schema={
        "type": "object",
        "properties": {
            "room_type": {"type": "string", "enum": list(booking.ROOM_TYPES)},
            "guest_name": {"type": "string", "description": "Full name of the guest."},
            "check_in": {"type": "string", "description": "Optional check-in date, YYYY-MM-DD."},
            "check_out": {"type": "string", "description": "Optional check-out date, YYYY-MM-DD."},
        },
        "required": ["room_type", "guest_name"],
    },
)

HOTEL_TOOLS = [types.Tool(function_declarations=[CHECK_AVAILABILITY, BOOK_ROOM])]


# ---------------------------------------------------------------------------
# Handlers (the code that actually runs)
# ---------------------------------------------------------------------------
def _check_availability(room_type: str | None = None) -> dict[str, Any]:
    rooms = booking.get_rooms(available_only=True, room_type=room_type)
    return {"available_rooms": rooms, "count": len(rooms)}


def _book_room(
    room_type: str,
    guest_name: str,
    check_in: str | None = None,
    check_out: str | None = None,
) -> dict[str, Any]:
    return booking.book_room(room_type, guest_name, check_in=check_in, check_out=check_out)


_HANDLERS: dict[str, Callable[..., dict[str, Any]]] = {
    "check_room_availability": _check_availability,
    "book_room": _book_room,
}


def execute_tool(name: str, args: dict[str, Any] | None) -> dict[str, Any]:
    """Run a tool by name. Errors are returned (not raised) so Gemini can explain them."""
    handler = _HANDLERS.get(name)
    if handler is None:
        logger.warning("Gemini requested unknown tool: %s", name)
        return {"success": False, "message": f"Unknown tool '{name}'."}

    try:
        logger.info("Running tool %s with %s", name, args)
        return handler(**(args or {}))
    except TypeError as exc:
        logger.warning("Bad arguments for %s: %s", name, exc)
        return {"success": False, "message": f"Invalid arguments: {exc}"}
    except Exception:
        logger.exception("Tool %s failed", name)
        return {"success": False, "message": "The booking system had an error. Please try again."}
