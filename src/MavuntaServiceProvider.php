<?php

declare(strict_types=1);

namespace Mavunta\Laravel;

use Mavunta\Mavunta;
use Mavunta\Laravel\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class MavuntaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/mavunta.php', 'mavunta');

        $this->app->singleton(Mavunta::class, function ($app) {
            $config = $app['config']['mavunta'];
            return new Mavunta([
                'apiKey' => $config['secret_key'] ?? '',
                'baseUrl' => $config['base_url'] ?? 'https://api.mavunta.com/v1',
            ]);
        });

        $this->app->singleton('mavunta', function ($app) {
            return new MavuntaManager($app->make(Mavunta::class));
        });
    }

    public function boot(): void
    {
        $this->publishes(
            [__DIR__ . '/../config/mavunta.php' => $this->app->configPath('mavunta.php')],
            'mavunta-config'
        );

        // Webhook receiver. Registered outside the `web` group, so it is not
        // subject to CSRF; the request is authenticated by its HMAC signature.
        $path = (string) config('mavunta.webhook_path', 'mavunta/webhook');
        Route::post($path, [WebhookController::class, 'handle'])->name('mavunta.webhook');
    }
}
