<?php

/*
|--------------------------------------------------------------------------
| Third Party Services
|--------------------------------------------------------------------------
| Laravel 12 merges this file with the framework defaults, so only the keys
| this app needs are listed here.
|
| hotel_ai = the Python FastAPI backend (RAG + Gemini + booking tool).
*/

return [

    'hotel_ai' => [
        'url' => env('PYTHON_AI_API_URL', 'http://127.0.0.1:8001'),
        'timeout' => (int) env('PYTHON_AI_TIMEOUT', 30),
    ],

];
