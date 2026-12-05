"""
HTTP endpoints. Each route is thin: validate input, call a service, shape output.

Routes are plain `def` (not async) on purpose: Gemini, ChromaDB and file access
are blocking calls, and FastAPI runs `def` routes in a thread pool.
"""

from fastapi import APIRouter, HTTPException, Query, status

from api.schemas import (
    BookingResult,
    BookingsResponse,
    BookRequest,
    ChatRequest,
    ChatResponse,
    MessageResponse,
    RoomsResponse,
)
from services import booking, rag
from services.receptionist import handle_message, memory
from utils.config import settings
from utils.logger import get_logger

logger = get_logger(__name__)
router = APIRouter()


@router.get("/health", tags=["system"])
def health():
    return {
        "status": "ok",
        "hotel": settings.hotel_name,
        "model": settings.gemini_model,
        "gemini_configured": bool(settings.gemini_api_key),
    }


# --- Chat ---------------------------------------------------------------------
@router.post("/chat", response_model=ChatResponse, tags=["chat"])
def chat(request: ChatRequest):
    """Talk to the AI receptionist. Booking requests are handled through tool calling."""
    reply = handle_message(request.message, request.session_id)
    return ChatResponse(
        response=reply.response,
        session_id=reply.session_id,
        booking=reply.booking,
        sources=reply.sources,
        fallback=reply.fallback,
    )


@router.delete("/chat/{session_id}", response_model=MessageResponse, tags=["chat"])
def reset_chat(session_id: str):
    """Forget a conversation (used by the 'New chat' button)."""
    memory.clear(session_id)
    return MessageResponse(message="Conversation cleared.")


# --- Rooms & bookings -----------------------------------------------------------
@router.get("/rooms", response_model=RoomsResponse, tags=["rooms"])
def list_rooms(
    available_only: bool = Query(False, description="Only rooms that can be booked now."),
    room_type: str | None = Query(None, description="Standard, Deluxe or Suite."),
):
    return RoomsResponse(rooms=booking.get_rooms(available_only=available_only, room_type=room_type))


@router.post("/book", response_model=BookingResult, status_code=status.HTTP_201_CREATED, tags=["rooms"])
def book(request: BookRequest):
    if not booking.normalize_room_type(request.room_type):
        raise HTTPException(status.HTTP_400_BAD_REQUEST, "room_type must be Standard, Deluxe or Suite.")

    result = booking.book_room(
        request.room_type,
        request.guest_name,
        room_number=request.room_number,
        check_in=request.check_in.isoformat() if request.check_in else None,
        check_out=request.check_out.isoformat() if request.check_out else None,
    )
    if not result["success"]:
        raise HTTPException(status.HTTP_409_CONFLICT, result["message"])
    return result


@router.get("/bookings", response_model=BookingsResponse, tags=["rooms"])
def list_bookings():
    return BookingsResponse(bookings=booking.get_bookings())


@router.delete("/bookings/{room_number}", response_model=MessageResponse, tags=["rooms"])
def cancel(room_number: int):
    if not booking.cancel_booking(room_number):
        raise HTTPException(status.HTTP_404_NOT_FOUND, f"Room {room_number} does not exist.")
    return MessageResponse(message=f"Booking for room {room_number} cancelled.")


# --- RAG admin -------------------------------------------------------------------
@router.post("/rag/rebuild", response_model=MessageResponse, tags=["system"])
def rebuild_knowledge_base():
    """Re-index the knowledge files after you edit them."""
    rag.create_vector_database()
    return MessageResponse(message="Knowledge base rebuilt.")
