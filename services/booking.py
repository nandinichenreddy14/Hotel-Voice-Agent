"""
Room booking tool.

Original functions are kept with the same names and return keys
(load_rooms, save_rooms, show_rooms, book_room, cancel_booking), so existing
callers keep working. Additions:
  * storage goes through services.storage (thread-safe, MongoDB-ready),
  * book_room accepts optional room_number / check_in / check_out and returns a
    booking_id,
  * get_rooms / get_bookings / normalize_room_type for the API and the LLM tool.
"""

import secrets
from datetime import datetime
from typing import Any

from services.storage import room_repository
from utils.logger import get_logger

logger = get_logger(__name__)

ROOM_TYPES = ("Standard", "Deluxe", "Suite")


def load_rooms() -> dict[str, Any]:
    return room_repository.load()


def save_rooms(data: dict[str, Any]) -> None:
    room_repository.save(data)


def normalize_room_type(room_type: str | None) -> str | None:
    """Map free text like 'deluxe room' or 'Presidential Suite' to a known type."""
    if not room_type:
        return None
    text = room_type.lower()
    for known in ROOM_TYPES:
        if known.lower() in text:
            return known
    return None


def _public_room(room: dict[str, Any]) -> dict[str, Any]:
    """Room fields that are safe to show to anyone (no guest details)."""
    return {
        "room": room["room"],
        "type": room["type"],
        "price": room["price"],
        "available": room["available"],
    }


def get_rooms(available_only: bool = False, room_type: str | None = None) -> list[dict[str, Any]]:
    rooms = load_rooms()["rooms"]
    wanted_type = normalize_room_type(room_type)
    result = []
    for room in rooms:
        if available_only and not room["available"]:
            continue
        if wanted_type and room["type"] != wanted_type:
            continue
        result.append(_public_room(room))
    return result


def get_bookings() -> list[dict[str, Any]]:
    """All currently booked rooms, including guest details."""
    bookings = []
    for room in load_rooms()["rooms"]:
        if not room["available"]:
            bookings.append(
                {
                    "booking_id": room.get("booking_id"),
                    "room": room["room"],
                    "type": room["type"],
                    "price": room["price"],
                    "customer": room.get("customer"),
                    "check_in": room.get("check_in"),
                    "check_out": room.get("check_out"),
                    "booked_at": room.get("booked_at"),
                }
            )
    return bookings


def show_rooms() -> None:
    print("\nAvailable Rooms")
    print("-" * 40)
    for room in get_rooms(available_only=True):
        print(f"Room {room['room']} | {room['type']} | ₹{room['price']}")


def _new_booking_id() -> str:
    return f"SGH-{datetime.now().year}-{secrets.token_hex(2).upper()}"


def book_room(
    room_type: str,
    customer_name: str,
    room_number: int | None = None,
    check_in: str | None = None,
    check_out: str | None = None,
) -> dict[str, Any]:
    """
    Book the first available room of room_type (or the exact room_number).

    Returns {"success": True, room, price, type, booking_id, customer, ...}
    or {"success": False, "message": "..."}.
    """
    normalized = normalize_room_type(room_type)
    if not normalized:
        return {
            "success": False,
            "message": f"Unknown room type '{room_type}'. Choose Standard, Deluxe or Suite.",
        }

    customer_name = (customer_name or "").strip()
    if not customer_name:
        return {"success": False, "message": "A guest name is required to book a room."}

    # Hold the lock across load + save so two guests can't get the same room.
    with room_repository.lock:
        hotel = load_rooms()

        for room in hotel["rooms"]:
            if room["type"] != normalized or not room["available"]:
                continue
            if room_number is not None and int(room["room"]) != int(room_number):
                continue

            booking_id = _new_booking_id()
            room["available"] = False
            room["customer"] = customer_name
            room["booking_id"] = booking_id
            room["booked_at"] = datetime.now().isoformat(timespec="seconds")
            if check_in:
                room["check_in"] = check_in
            if check_out:
                room["check_out"] = check_out

            save_rooms(hotel)
            logger.info("Booked room %s (%s) for %s [%s]", room["room"], normalized, customer_name, booking_id)

            return {
                "success": True,
                "booking_id": booking_id,
                "room": room["room"],
                "price": room["price"],
                "type": room["type"],
                "customer": customer_name,
                "check_in": check_in,
                "check_out": check_out,
            }

    if room_number is not None:
        message = f"Room {room_number} is not an available {normalized} room."
    else:
        message = f"No {normalized} rooms available."
    logger.info("Booking failed: %s", message)
    return {"success": False, "message": message}


def cancel_booking(room_number: int) -> bool:
    """Free a booked room. Returns True if the room exists."""
    with room_repository.lock:
        hotel = load_rooms()

        for room in hotel["rooms"]:
            if int(room["room"]) == int(room_number):
                room["available"] = True
                for key in ("customer", "booking_id", "booked_at", "check_in", "check_out"):
                    room.pop(key, None)

                save_rooms(hotel)
                logger.info("Cancelled booking for room %s", room_number)
                return True

    return False
