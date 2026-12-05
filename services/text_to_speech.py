import asyncio
import edge_tts
import os

VOICE = "en-US-AriaNeural"

async def _speak(text):
    communicate = edge_tts.Communicate(text=text, voice=VOICE)
    await communicate.save("voice.mp3")

    os.system('start /min wmplayer voice.mp3')

def speak(text):
    asyncio.run(_speak(text))