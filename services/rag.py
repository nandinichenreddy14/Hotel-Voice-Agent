"""
Retrieval-Augmented Generation (RAG) over the hotel knowledge base.

Pipeline:
  1. load_documents()      - read knowledge/*.txt and data/hotel_info.json
  2. split_documents()     - chunk them (RecursiveCharacterTextSplitter)
  3. get_embeddings()      - Sentence Transformers (all-MiniLM-L6-v2)
  4. create_vector_database() - store chunks + embeddings in ChromaDB (vectordb/)
  5. search() / build_context() - retrieve the top-k chunks for a question

Run `python -m services.rag` to (re)build the database after editing the
knowledge files. The API also builds it automatically on first use.
"""

import json
import threading
from typing import Any

from langchain_chroma import Chroma
from langchain_core.documents import Document
from langchain_core.embeddings import Embeddings
from langchain_text_splitters import RecursiveCharacterTextSplitter

from utils.config import settings
from utils.logger import get_logger

logger = get_logger(__name__)

_embeddings: Embeddings | None = None
_vector_db: Chroma | None = None
_db_lock = threading.Lock()


# ---------------------------------------------------------------------------
# 1. Load
# ---------------------------------------------------------------------------
def _hotel_info_as_text() -> str:
    """Turn data/hotel_info.json into readable lines so it is searchable too."""
    try:
        with open(settings.hotel_info_file, "r", encoding="utf-8") as file:
            info = json.load(file)
    except (FileNotFoundError, json.JSONDecodeError) as exc:
        logger.warning("Could not read hotel_info.json for RAG: %s", exc)
        return ""

    lines = ["Hotel Information"]
    for key, value in info.items():
        label = key.replace("_", " ").title()
        lines.append(f"{label}: {value}")
    return "\n".join(lines)


def load_documents() -> list[Document]:
    documents: list[Document] = []

    knowledge_dir = settings.knowledge_dir
    if knowledge_dir.is_dir():
        for path in sorted(knowledge_dir.glob("*.txt")):
            text = path.read_text(encoding="utf-8").strip()
            if text:
                documents.append(Document(page_content=text, metadata={"source": path.name}))
    else:
        logger.warning("Knowledge folder not found: %s", knowledge_dir)

    hotel_text = _hotel_info_as_text()
    if hotel_text:
        documents.append(Document(page_content=hotel_text, metadata={"source": "hotel_info.json"}))

    logger.info("Loaded %d documents", len(documents))
    return documents


# ---------------------------------------------------------------------------
# 2. Chunk
# ---------------------------------------------------------------------------
def split_documents(documents: list[Document]) -> list[Document]:
    splitter = RecursiveCharacterTextSplitter(
        chunk_size=settings.rag_chunk_size,
        chunk_overlap=settings.rag_chunk_overlap,
    )
    chunks = splitter.split_documents(documents)
    logger.info("Created %d chunks", len(chunks))
    return chunks


# ---------------------------------------------------------------------------
# 3. Embeddings
# ---------------------------------------------------------------------------
def get_embeddings() -> Embeddings:
    """Sentence Transformers embeddings, loaded once (the model is ~90 MB)."""
    global _embeddings
    if _embeddings is None:
        from langchain_huggingface import HuggingFaceEmbeddings  # heavy import, load lazily

        logger.info("Loading embedding model: %s", settings.embedding_model)
        _embeddings = HuggingFaceEmbeddings(model_name=settings.embedding_model)
    return _embeddings


def set_embeddings(embeddings: Embeddings) -> None:
    """Override the embedding model (used by tests)."""
    global _embeddings, _vector_db
    _embeddings = embeddings
    _vector_db = None


# ---------------------------------------------------------------------------
# 4. Store in ChromaDB
# ---------------------------------------------------------------------------
def _open_chroma() -> Chroma:
    return Chroma(
        collection_name=settings.rag_collection,
        embedding_function=get_embeddings(),
        persist_directory=str(settings.vectordb_dir),
    )


def create_vector_database() -> Chroma:
    """(Re)build the vector database from scratch."""
    global _vector_db
    with _db_lock:
        chunks = split_documents(load_documents())

        db = _open_chroma()
        db.delete_collection()  # drop old chunks so edits don't leave stale data
        db = _open_chroma()
        if chunks:
            db.add_documents(chunks)

        _vector_db = db
        logger.info("Vector database created with %d chunks at %s", len(chunks), settings.vectordb_dir)
        return db


def get_vector_db() -> Chroma:
    """Open the existing database, building it first if it is empty."""
    global _vector_db
    if _vector_db is not None:
        return _vector_db

    with _db_lock:
        if _vector_db is None:
            db = _open_chroma()
            if db._collection.count() > 0:
                _vector_db = db
                logger.info("Opened vector database (%d chunks)", db._collection.count())

    if _vector_db is None:
        logger.info("Vector database is empty - building it now")
        create_vector_database()
    return _vector_db


# ---------------------------------------------------------------------------
# 5. Search
# ---------------------------------------------------------------------------
def search(query: str, k: int | None = None) -> list[dict[str, Any]]:
    """Return the top-k chunks: [{"content", "source", "score"}] (lower score = closer)."""
    k = k or settings.rag_top_k
    results = get_vector_db().similarity_search_with_score(query, k=k)
    return [
        {
            "content": doc.page_content,
            "source": doc.metadata.get("source", "unknown"),
            "score": round(float(score), 4),
        }
        for doc, score in results
    ]


def build_context(query: str, k: int | None = None) -> tuple[str, list[str]]:
    """Retrieve chunks and format them for the prompt. Returns (context, sources)."""
    try:
        hits = search(query, k)
    except Exception:
        logger.exception("RAG search failed; continuing without context")
        return "", []

    context = "\n\n".join(f"[{hit['source']}]\n{hit['content']}" for hit in hits)
    sources = sorted({hit["source"] for hit in hits})
    return context, sources


if __name__ == "__main__":
    create_vector_database()
    print("Vector database created successfully!")
