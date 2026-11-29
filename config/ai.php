<?php

return [
    'provider' => env('AI_PROVIDER', 'groq'),
    'api_key' => env('AI_API_KEY', env('GEMINI_API_KEY', '')),
    'base_url' => env('AI_BASE_URL', ''),
    'model' => env('AI_MODEL', ''),
    'timeout' => (int)env('AI_TIMEOUT', 35),
    'temperature' => (float)env('AI_TEMPERATURE', 0.35),
    'max_tokens' => (int)env('AI_MAX_TOKENS', 2400),

    'providers' => [
        'groq' => [
            'label' => 'Groq Cloud (GPT-OSS 120B — Miễn phí siêu nhanh)',
            'driver' => 'openai_compat',
            'base_url' => 'https://api.groq.com/openai/v1',
            'default_model' => 'openai/gpt-oss-120b',
        ],
        'gemini' => [
            'label' => 'Google Gemini (Gemini 2.0 Flash)',
            'driver' => 'gemini',
            'base_url' => 'https://generativelanguage.googleapis.com/v1beta',
            'default_model' => 'gemini-2.0-flash',
        ],
        'openrouter' => [
            'label' => 'OpenRouter (Đa mô hình Free/Paid)',
            'driver' => 'openai_compat',
            'base_url' => 'https://openrouter.ai/api/v1',
            'default_model' => 'meta-llama/llama-3.3-70b-instruct:free',
        ],
        'openai' => [
            'label' => 'OpenAI (GPT-4o-mini)',
            'driver' => 'openai_compat',
            'base_url' => 'https://api.openai.com/v1',
            'default_model' => 'gpt-4o-mini',
        ],
        'ollama' => [
            'label' => 'Ollama Local (Chạy offline trên máy)',
            'driver' => 'openai_compat',
            'base_url' => 'http://127.0.0.1:11434/v1',
            'default_model' => 'qwen2.5:7b',
        ],
    ],
];
