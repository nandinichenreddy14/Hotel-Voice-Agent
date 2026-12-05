import speech_recognition as sr

from utils.logger import get_logger

logger = get_logger(__name__)


def listen() -> str:
    """Record one phrase from the microphone and return it as text ('' if not understood)."""
    recognizer = sr.Recognizer()

    with sr.Microphone() as source:
        print("🎤 Listening...")
        recognizer.adjust_for_ambient_noise(source)

        audio = recognizer.listen(source)

    try:
        text = recognizer.recognize_google(audio)
        print("You said:", text)
        return text

    except sr.UnknownValueError:
        # Speech was unclear - not an error, just ask again.
        return ""
    except sr.RequestError as exc:
        logger.error("Speech recognition service unavailable: %s", exc)
        return ""
