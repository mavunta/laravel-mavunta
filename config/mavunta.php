<?php

return [
    // Your cwk_test_… (sandbox) or cwk_live_… (live) secret key.
    'secret_key' => env('MAVUNTA_SECRET_KEY'),

    // The signing secret of the webhook endpoint you registered in the Mavunta
    // console (points at the route below).
    'webhook_secret' => env('MAVUNTA_WEBHOOK_SECRET'),

    // API base URL. Test vs live is selected by the key prefix.
    'base_url' => env('MAVUNTA_BASE_URL', 'https://api.mavunta.com/v1'),

    // The package registers POST {webhook_path} and verifies signatures, then
    // dispatches Mavunta\Laravel\Events\MavuntaWebhookReceived.
    'webhook_path' => env('MAVUNTA_WEBHOOK_PATH', 'mavunta/webhook'),
];
