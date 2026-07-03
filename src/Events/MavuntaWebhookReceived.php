<?php

declare(strict_types=1);

namespace Mavunta\Laravel\Events;

/**
 * Dispatched after a webhook signature is verified. Listen for it and act on
 * `$event->type()` (for example `payment_intent.paid`). Deduplicate on the
 * event id, available via `$event->id()`.
 */
class MavuntaWebhookReceived
{
    /**
     * @param array<string,mixed> $event The full decoded event.
     */
    public function __construct(public array $event)
    {
    }

    public function id(): string
    {
        return isset($this->event['id']) ? (string) $this->event['id'] : '';
    }

    public function type(): string
    {
        return isset($this->event['type']) ? (string) $this->event['type'] : '';
    }

    /**
     * @return array<string,mixed>
     */
    public function data(): array
    {
        return isset($this->event['data']) && is_array($this->event['data']) ? $this->event['data'] : [];
    }
}
