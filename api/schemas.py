"""Request/response models for the FastAPI backend (validated by Pydantic)."""

from datetime import date

from pydantic import BaseModel, Field, model_validator


# --- Chat ---------------------------------------------------------------------
class ChatRequest(BaseModel):
    message: str = Field(..., min_length=1, max_length=1000, examples=["Book a Deluxe room"])
    session_id: str | None = Field(
        None, max_length=64, description="Send back the session_id you received to continue a conversation."
    )


class BookingResult(BaseModel):
    booking_id: str
    room: int
    type: str
    price: int
    customer: str
    check_in: str | None = None
    check_out: str | None = None


class ChatResponse(BaseModel):
    response: str
    session_id: str
    booking: BookingResult | None = Field(None, description="Present when this message created a booking.")
    sources: list[str] = Field(default_factory=list, description="Knowledge files used for the answer.")
    fallback: bool = Field(False, description="True when Gemini was unavailable and a basic answer was used.")


# --- Rooms & bookings -----------------------------------------------------------
class Room(BaseModel):
    room: int
    type: str
    price: int
    available: bool


class RoomsResponse(BaseModel):
    rooms: list[Room]


class BookRequest(BaseModel):
    room_type: str = Field(..., examples=["Deluxe"], description="Standard, Deluxe or Suite (e.g. 'Deluxe Room' also works).")
    guest_name: str = Field(..., min_length=1, max_length=100)
    room_number: int | None = Field(None, description="Book this exact room instead of the first free one.")
    check_in: date | None = None
    check_out: date | None = None

    @model_validator(mode="after")
    def check_dates(self):
        if self.check_in and self.check_out and self.check_out <= self.check_in:
            raise ValueError("check_out must be after check_in")
        return self


class BookingRecord(BaseModel):
    booking_id: str | None = None
    room: int
    type: str
    price: int
    customer: str | None = None
    check_in: str | None = None
    check_out: str | None = None
    booked_at: str | None = None


class BookingsResponse(BaseModel):
    bookings: list[BookingRecord]


class MessageResponse(BaseModel):
    message: str
