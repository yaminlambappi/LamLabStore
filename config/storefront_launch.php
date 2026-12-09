<?php

return [
    'insights_enabled' => env('INSIGHTS_ENABLED', false),
    'engineer_availability_line' => env('ENGINEER_AVAILABILITY_LINE'),
    'project_inquiries_to' => 'hello@lamlab.me',

    'chatbot' => [
        'enabled' => env('CHATBOT_ENABLED', false),
        'api_key' => env('GEMINI_API_KEY'),
        'daily_cap' => (int) env('CHATBOT_DAILY_CAP', 200),
    ],
];
