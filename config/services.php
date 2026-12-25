<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'google' => [
        'client_id'     => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect'      => env('GOOGLE_REDIRECT_URI'),
    ],

    'waha' => [
        'url'     => env('WAHA_URL'),
        'key'     => env('WAHA_API_KEY'),
        'session' => env('WAHA_SESSION', 'default'),
    ],

    'n8n' => [
        'ocr_url' => env('N8N_OCR_WEBHOOK_URL'),
    ],

    /*
    |--------------------------------------------------------------------------
    | AI Chat Services (Raybot)
    |--------------------------------------------------------------------------
    | Urutan: Groq (utama) -> DeepSeek (cadangan jika Groq gagal)
    |
    | Groq:     https://api.groq.com/openai/v1
    | DeepSeek: https://api.deepseek.com
    */
    'ai' => [
        'per_day'      => (int) env('AI_CHAT_PER_DAY', 120),
        'global_daily' => (int) env('AI_CHAT_GLOBAL_DAILY', 2500),

        'groq_api_key'  => env('GROQ_API_KEY'),
        'groq_model'    => env('GROQ_MODEL', 'openai/gpt-oss-120b'),
        'groq_base_url' => env('GROQ_BASE_URL', 'https://api.groq.com/openai/v1'),
        'groq_vision_model' => env('GROQ_VISION_MODEL', 'qwen/qwen3.6-27b'),

        'deepseek_api_key' => env('DEEPSEEK_API_KEY'),
        'deepseek_model'   => env('DEEPSEEK_MODEL', 'deepseek-chat'),
        'deepseek_base_url'=> env('DEEPSEEK_BASE_URL', 'https://api.deepseek.com'),
    ],

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
