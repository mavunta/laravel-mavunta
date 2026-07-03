<?php

declare(strict_types=1);

namespace Mavunta\Laravel;

use Mavunta\Mavunta;

/**
 * Thin Laravel-facing wrapper so the Facade exposes the SDK's resource
 * namespaces as methods, e.g. Mavunta::paymentIntents()->create([...]).
 */
class MavuntaManager
{
    public function __construct(private Mavunta $client)
    {
    }

    public function client(): Mavunta
    {
        return $this->client;
    }

    public function paymentIntents(): \Mavunta\PaymentIntents
    {
        return $this->client->paymentIntents;
    }

    public function paymentLinks(): \Mavunta\PaymentLinks
    {
        return $this->client->paymentLinks;
    }

    public function quotes(): \Mavunta\Quotes
    {
        return $this->client->quotes;
    }

    public function rates(): \Mavunta\Rates
    {
        return $this->client->rates;
    }

    public function auth(): \Mavunta\Auth
    {
        return $this->client->auth;
    }

    public function webhooks(): \Mavunta\Webhooks
    {
        return $this->client->webhooks;
    }
}
