"""
Central configuration for the Python backend.

Every setting is read from environment variables (loaded from the project's
.env file) with a sensible default, so nothing is hard-coded across modules.
Import the shared ``settings`` object instead of calling os.getenv() everywhere.
"""

import os
from dataclasses import dataclass, field
from pathlib import Path

from dotenv import load_dotenv

# Project root = folder that contains main.py
BASE_DIR = Path(__file__).resolve().parent.parent

load_dotenv(BASE_DIR / ".env")


def _resolve_dir(*candidates: str) -> Path:
    """Return the first existing folder among candidates (handles Knowledge vs knowledge)."""
    for name in candidates:
        path = BASE_DIR / name
        if path.is_dir():
            return path
    return BASE_DIR / candidates[0]


def _env_list(name: str, default: str) -> list[str]:
    raw = os.getenv(name, default)
    return [item.strip() for item in raw.split(",") if item.strip()]


@dataclass(frozen=True)
class Settings:
    # --- Hotel ---------------------------------------------------------------
    hotel_name: str = os.getenv("HOTEL_NAME", "Sunrise Grand Hotel")

    # --- Gemini ----------------------------------------------------------------
    gemini_api_key: str | None = os.getenv("GEMINI_API_KEY")
    gemini_model: str = os.getenv("GEMINI_MODEL", "gemini-3.6-flash")

    # --- Paths -----------------------------------------------------------------
    data_dir: Path = BASE_DIR / "data"
    knowledge_dir: Path = field(default_factory=lambda: _resolve_dir("knowledge", "Knowledge"))
    vectordb_dir: Path = BASE_DIR / "vectordb"

    # --- RAG -------------------------------------------------------------------
    embedding_model: str = os.getenv("RAG_EMBEDDING_MODEL", "all-MiniLM-L6-v2")
    rag_top_k: int = int(os.getenv("RAG_TOP_K", "4"))
    rag_chunk_size: int = int(os.getenv("RAG_CHUNK_SIZE", "300"))
    rag_chunk_overlap: int = int(os.getenv("RAG_CHUNK_OVERLAP", "50"))
    rag_collection: str = os.getenv("RAG_COLLECTION", "hotel_knowledge")

    # --- FastAPI ---------------------------------------------------------------
    api_host: str = os.getenv("AI_API_HOST", "127.0.0.1")
    api_port: int = int(os.getenv("AI_API_PORT", "8001"))
    cors_origins: list[str] = field(
        default_factory=lambda: _env_list(
            "AI_API_CORS_ORIGINS",
            "http://localhost:8000,http://127.0.0.1:8000,http://127.0.0.1:8080,http://localhost:8080",
        )
    )

    # --- Conversation memory -----------------------------------------------------
    max_history_turns: int = int(os.getenv("AI_MAX_HISTORY_TURNS", "10"))

    # --- Logging ---------------------------------------------------------------
    log_level: str = os.getenv("AI_LOG_LEVEL", "INFO").upper()
    log_dir: Path = BASE_DIR / "logs"

    @property
    def bookings_file(self) -> Path:
        return self.data_dir / "bookings.json"

    @property
    def hotel_info_file(self) -> Path:
        return self.data_dir / "hotel_info.json"


settings = Settings()
