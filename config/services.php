<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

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

    'anthropic' => [
        'api_key' => env('ANTHROPIC_API_KEY'),

        // Which agent RunAgentAction uses when a caller doesn't name one.
        'default_agent' => env('ANTHROPIC_DEFAULT_AGENT', 'debt_collection_advisor'),

        // Managed Agents, keyed by a short name used from RunAgentAction.
        // The agent's model, system prompt and tools live server-side; from
        // code we only reference the agent + its environment by ID. To add an
        // agent: drop a new block here + its two env vars — no code changes.
        'agents' => [
            'debt_collection_advisor' => [
                'agent_id' => env('ANTHROPIC_DEBT_COLLECTION_ADVISOR_AGENT_ID'),
                'environment_id' => env('ANTHROPIC_DEBT_COLLECTION_ADVISOR_ENVIRONMENT_ID'),
            ],
        ],
    ],

];
