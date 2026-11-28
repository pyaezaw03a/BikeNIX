<?php

return [

    /*
    |--------------------------------------------------------------------------
    | AI Recommendation System
    |--------------------------------------------------------------------------
    |
    | BikeNix scores bikes from rider favorites, ownership reviews, and specs.
    | When an OpenAI key is set, natural-language prompts can refine intent.
    |
    */

    'enabled' => env('AI_RECOMMENDATIONS_ENABLED', true),

    'openai' => [
        'key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
        'base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
        'timeout' => (int) env('OPENAI_TIMEOUT', 20),
    ],

    'cache_ttl' => (int) env('AI_RECOMMENDATION_CACHE_TTL', 900),

    'limits' => [
        'home' => 3,
        'similar' => 3,
        'account' => 3,
        'page' => 9,
    ],

];
