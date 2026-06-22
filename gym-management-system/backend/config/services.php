<?php

return [
    'whatsapp' => [
        'driver' => env('WHATSAPP_DRIVER', 'mock'),
        'meta' => [
            'phone_id'     => env('META_WHATSAPP_PHONE_ID'),
            'token'        => env('META_WHATSAPP_TOKEN'),
            'verify_token' => env('META_WHATSAPP_VERIFY_TOKEN'),
        ],
        'twilio' => [
            'sid'   => env('TWILIO_SID'),
            'token' => env('TWILIO_TOKEN'),
            'from'  => env('TWILIO_WHATSAPP_FROM'),
        ],
    ],

    'ai' => [
        'driver'  => env('AI_DRIVER', 'claude'),
        'api_key' => env('EMERGENT_LLM_KEY'),
    ],

    'biometric' => [
        'driver' => env('BIOMETRIC_DRIVER', 'mock'),
    ],
];
