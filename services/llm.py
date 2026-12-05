"""
Gemini LLM integration.

  * build_prompt()       - the receptionist prompt with retrieved RAG context
  * generate_reply()     - prompt + conversation history + tool calling loop
  * ask_gemini()         - original function, kept for backward compatibility

The Gemini client is created lazily, so the API can start (and report a clear
error) even when GEMINI_API_KEY is missing.
"""

from dataclasses import dataclass, field
from typing import Any

from google import genai
from google.genai import errors as genai_errors
from google.genai import types

from services.tools import HOTEL_TOOLS, execute_tool
from utils.config import settings
from utils.logger import get_logger

logger = get_logger(__name__)

MAX_TOOL_ROUNDS = 3

SYSTEM_INSTRUCTION = f"""You are Aria, the AI receptionist of {settings.hotel_name}.

Rules:
- Use ONLY the provided hotel context and tool results. Never invent prices, timings or policies.
- If the information is not in the context, politely say you don't have that information
  and offer to connect the guest with the front desk.
- Keep answers short, warm and professional (2-4 sentences). Replies may be read aloud.
- Room bookings: you need the room type (Standard, Deluxe or Suite) and the guest's name.
  If either is missing, ask for it. When you have both, call the book_room tool.
- After a booking, confirm the room number, room type, price per night and booking ID.
- To check what is free, call check_room_availability instead of guessing.
"""

PROMPT_TEMPLATE = """You are an AI receptionist of {hotel_name}.
Use ONLY the provided hotel context.
If information is unavailable, politely say so.

Hotel Context:
{context}

Customer Question:
{question}"""


class LLMError(Exception):
    """Raised when Gemini cannot be reached or is not configured."""


@dataclass
class LLMResult:
    text: str
    tool_results: list[dict[str, Any]] = field(default_factory=list)


_client: genai.Client | None = None


def get_client() -> genai.Client:
    global _client
    if _client is None:
        if not settings.gemini_api_key:
            raise LLMError("GEMINI_API_KEY is not set. Add it to the .env file.")
        _client = genai.Client(api_key=settings.gemini_api_key)
    return _client


def build_prompt(question: str, context: str) -> str:
    return PROMPT_TEMPLATE.format(
        hotel_name=settings.hotel_name,
        context=context.strip() or "(no matching hotel information found)",
        question=question.strip(),
    )


def _generation_config() -> types.GenerateContentConfig:
    return types.GenerateContentConfig(
        system_instruction=SYSTEM_INSTRUCTION,
        tools=HOTEL_TOOLS,
        # We run tools ourselves so we can return booking details to the frontend.
        automatic_function_calling=types.AutomaticFunctionCallingConfig(disable=True),
        temperature=0.3,
    )


def generate_reply(
    question: str,
    context: str,
    history: list[types.Content] | None = None,
) -> LLMResult:
    """
    Ask Gemini with RAG context. If Gemini calls a tool (e.g. book_room), run it,
    send the result back, and return Gemini's final answer plus the tool results.
    """
    client = get_client()
    contents: list[types.Content] = list(history or [])
    contents.append(types.Content(role="user", parts=[types.Part.from_text(text=build_prompt(question, context))]))

    tool_results: list[dict[str, Any]] = []
    config = _generation_config()

    try:
        for _ in range(MAX_TOOL_ROUNDS + 1):
            response = client.models.generate_content(
                model=settings.gemini_model,
                contents=contents,
                config=config,
            )

            calls = response.function_calls or []
            if not calls:
                text = (response.text or "").strip()
                return LLMResult(text=text or "I'm sorry, could you please repeat that?", tool_results=tool_results)

            # Keep Gemini's function-call turn in the conversation, then answer it.
            contents.append(response.candidates[0].content)
            response_parts = []
            for call in calls:
                args = dict(call.args or {})
                result = execute_tool(call.name, args)
                tool_results.append({"name": call.name, "args": args, "result": result})
                response_parts.append(types.Part.from_function_response(name=call.name, response={"result": result}))
            contents.append(types.Content(role="user", parts=response_parts))

        logger.warning("Stopped after %d tool rounds", MAX_TOOL_ROUNDS)
        return LLMResult(
            text="I've processed your request. Is there anything else I can help you with?",
            tool_results=tool_results,
        )

    except genai_errors.APIError as exc:
        logger.error("Gemini API error: %s", exc)
        raise LLMError(f"Gemini API error: {exc}") from exc
    except LLMError:
        raise
    except Exception as exc:
        logger.exception("Unexpected error while calling Gemini")
        raise LLMError(str(exc)) from exc


def ask_gemini(question: str, hotel_info: dict | str) -> str:
    """Original helper: answer a question from hotel_info only (no RAG, no tools)."""
    response = get_client().models.generate_content(
        model=settings.gemini_model,
        contents=build_prompt(question, str(hotel_info)),
    )
    return response.text
