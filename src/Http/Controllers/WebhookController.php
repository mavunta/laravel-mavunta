<?php

declare(strict_types=1);

namespace Mavunta\Laravel\Http\Controllers;

use Mavunta\MavuntaError;
use Mavunta\Laravel\Events\MavuntaWebhookReceived;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class WebhookController
{
    public function handle(Request $request): JsonResponse
    {
        $payload = $request->getContent();
        $signature = (string) $request->header('Mavunta-Signature', '');
        $timestamp = (string) $request->header('Mavunta-Timestamp', '');
        $secret = (string) config('mavunta.webhook_secret', '');

        if ($secret === '') {
            return response()->json(['error' => 'webhook_not_configured'], 500);
        }

        try {
            $event = app('mavunta')->webhooks()->verify($payload, $signature, $timestamp, $secret);
        } catch (MavuntaError $e) {
            return response()->json(['error' => 'invalid_signature'], 400);
        }

        event(new MavuntaWebhookReceived($event));

        return response()->json(['ok' => true]);
    }
}
