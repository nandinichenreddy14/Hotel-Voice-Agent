"""
Shared logging setup.

Logs go to the console and to logs/receptionist.log (rotated at 1 MB, 3 backups),
so every module logs the same way:

    from utils.logger import get_logger
    logger = get_logger(__name__)
"""

import logging
from logging.handlers import RotatingFileHandler

from utils.config import settings

_LOG_FORMAT = "%(asctime)s | %(levelname)-8s | %(name)s | %(message)s"
_configured = False


def _configure_root() -> None:
    global _configured
    if _configured:
        return

    root = logging.getLogger("hotel_ai")
    root.setLevel(settings.log_level)
    formatter = logging.Formatter(_LOG_FORMAT)

    console = logging.StreamHandler()
    console.setFormatter(formatter)
    root.addHandler(console)

    try:
        settings.log_dir.mkdir(parents=True, exist_ok=True)
        file_handler = RotatingFileHandler(
            settings.log_dir / "receptionist.log",
            maxBytes=1_000_000,
            backupCount=3,
            encoding="utf-8",
        )
        file_handler.setFormatter(formatter)
        root.addHandler(file_handler)
    except OSError:
        root.warning("Could not create log file; logging to console only.")

    root.propagate = False
    _configured = True


def get_logger(name: str) -> logging.Logger:
    """Return a logger under the shared 'hotel_ai' namespace."""
    _configure_root()
    short_name = name.split(".")[-1] if name != "__main__" else "main"
    return logging.getLogger(f"hotel_ai.{short_name}")
