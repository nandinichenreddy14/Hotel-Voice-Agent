"""
Storage layer for room/booking data.

Why this file exists: booking.py used to open bookings.json directly. Putting
file access behind a small repository class means:
  * FastAPI can handle concurrent requests safely (a lock + atomic writes),
  * moving to MongoDB later only needs a new class with the same two methods
    (load / save) - booking.py and the API do not change.

MongoDB migration sketch (not used yet):

    class MongoRoomRepository:
        def __init__(self, uri, db="hotel"):
            self.col = MongoClient(uri)[db]["rooms"]
        def load(self):
            return {"rooms": list(self.col.find({}, {"_id": 0}))}
        def save(self, data):
            for room in data["rooms"]:
                self.col.replace_one({"room": room["room"]}, room, upsert=True)
"""

import json
import os
import tempfile
import threading
from pathlib import Path
from typing import Any, Protocol

from utils.config import settings
from utils.logger import get_logger

logger = get_logger(__name__)


class RoomRepository(Protocol):
    """Anything that can load and save the {"rooms": [...]} document."""

    lock: threading.RLock

    def load(self) -> dict[str, Any]: ...

    def save(self, data: dict[str, Any]) -> None: ...


class JsonRoomRepository:
    """Stores rooms in a JSON file (data/bookings.json)."""

    def __init__(self, path: Path):
        self.path = Path(path)
        # Re-entrant so a read-modify-write can hold the lock across load + save.
        self.lock = threading.RLock()

    def load(self) -> dict[str, Any]:
        with self.lock:
            try:
                with open(self.path, "r", encoding="utf-8") as file:
                    return json.load(file)
            except FileNotFoundError:
                logger.error("Bookings file not found: %s", self.path)
                raise
            except json.JSONDecodeError as exc:
                logger.error("Bookings file is not valid JSON: %s", exc)
                raise

    def save(self, data: dict[str, Any]) -> None:
        """Write to a temp file first, then replace - a crash never leaves half a file."""
        with self.lock:
            directory = self.path.parent
            fd, tmp_path = tempfile.mkstemp(dir=directory, suffix=".tmp")
            try:
                with os.fdopen(fd, "w", encoding="utf-8") as file:
                    json.dump(data, file, indent=4, ensure_ascii=False)
                os.replace(tmp_path, self.path)
            except Exception:
                if os.path.exists(tmp_path):
                    os.remove(tmp_path)
                raise


# Single shared instance used by the whole app.
room_repository: RoomRepository = JsonRoomRepository(settings.bookings_file)
