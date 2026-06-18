<?php

// FarazSMS · IranPayamak (فراز اس ام اس · ایران پیامک) — https://farazsms.com

namespace FarazSMS\Laravel;

use FarazSMS\FarazSMS;
use Illuminate\Support\ServiceProvider;

class FarazSMSServiceProvider extends ServiceProvider
{
    /**
     * Register the FarazSMS client as a singleton in the container.
     */
    public function register(): void
    {
        // Merge the package config so consumers always have sane defaults,
        // even before they publish their own copy.
        $this->mergeConfigFrom(__DIR__ . '/../config/farazsms.php', 'farazsms');

        $this->app->singleton(FarazSMS::class, function ($app) {
            $config = $app['config']['farazsms'];

            $client = new FarazSMS($config['api_key'] ?? '');

            // The base PHP client may expose an optional base URL override.
            // Apply it only when configured and supported, so we stay
            // compatible with older client versions.
            if (! empty($config['base_url']) && method_exists($client, 'setBaseUrl')) {
                $client->setBaseUrl($config['base_url']);
            }

            return $client;
        });

        // Convenient string alias used by the Facade.
        $this->app->alias(FarazSMS::class, 'farazsms');
    }

    /**
     * Publish the configuration file for customization.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/farazsms.php' => $this->app->configPath('farazsms.php'),
            ], 'farazsms-config');
        }
    }
}
