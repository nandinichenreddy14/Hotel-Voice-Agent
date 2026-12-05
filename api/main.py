"""
FastAPI application.

Run from the project root:
    uvicorn api.main:app --reload --port 8001

Interactive docs: http://127.0.0.1:8001/docs
"""

import threading
import time
from contextlib import asynccontextmanager

from fastapi import FastAPI, Request
from fastapi.middleware.cors import CORSMiddleware
from fastapi.responses import JSONResponse

from api.routes import router
from services import rag
from utils.config import settings
from utils.logger import get_logger

logger = get_logger(__name__)


def _warm_up_rag() -> None:
    """Load the embedding model and vector DB in the background so the first chat is fast."""
    try:
        rag.get_vector_db()
    except Exception:
        logger.exception("RAG warm-up failed - chat will retry on first request")


@asynccontextmanager
async def lifespan(app: FastAPI):
    logger.info("Starting %s AI backend (model: %s)", settings.hotel_name, settings.gemini_model)
    if not settings.gemini_api_key:
        logger.warning("GEMINI_API_KEY is missing - /chat will use offline fallback answers")
    threading.Thread(target=_warm_up_rag, daemon=True).start()
    yield
    logger.info("Shutting down AI backend")


app = FastAPI(
    title=f"{settings.hotel_name} - AI Receptionist API",
    version="1.0.0",
    description="RAG + Gemini + tool calling backend for the hotel voice receptionist.",
    lifespan=lifespan,
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=settings.cors_origins,
    allow_methods=["*"],
    allow_headers=["*"],
)


@app.middleware("http")
async def log_requests(request: Request, call_next):
    start = time.perf_counter()
    response = await call_next(request)
    elapsed_ms = (time.perf_counter() - start) * 1000
    logger.info("%s %s -> %s (%.0f ms)", request.method, request.url.path, response.status_code, elapsed_ms)
    return response


@app.exception_handler(Exception)
async def unhandled_error(request: Request, exc: Exception):
    logger.exception("Unhandled error on %s %s", request.method, request.url.path)
    return JSONResponse(status_code=500, content={"detail": "Internal server error. Please try again."})


app.include_router(router)


if __name__ == "__main__":
    import uvicorn

    uvicorn.run("api.main:app", host=settings.api_host, port=settings.api_port, reload=True)
