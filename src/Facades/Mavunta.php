<?php

declare(strict_types=1);

namespace Mavunta\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Mavunta\PaymentIntents paymentIntents()
 * @method static \Mavunta\PaymentLinks paymentLinks()
 * @method static \Mavunta\Quotes quotes()
 * @method static \Mavunta\Rates rates()
 * @method static \Mavunta\Auth auth()
 * @method static \Mavunta\Webhooks webhooks()
 * @method static \Mavunta\Mavunta client()
 *
 * @see \Mavunta\Laravel\MavuntaManager
 */
class Mavunta extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'mavunta';
    }
}
