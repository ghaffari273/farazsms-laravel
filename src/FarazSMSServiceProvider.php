<?php

// FarazSMS · IranPayamak (فراز اس ام اس · ایران پیامک) — https://farazsms.com

namespace FarazSMS\Laravel;

use FarazSMS\FarazSMS;
use FarazSMS\Laravel\Notifications\FarazsmsChannel;
use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\Facades\Notification;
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

            // The client takes the base URL as its second constructor argument.
            // Fall back to the client's own default when it is unset or empty.
            return new FarazSMS(
                $config['api_key'] ?? '',
                ($config['base_url'] ?? null) ?: FarazSMS::BASE
            );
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

        $this->registerNotificationChannel();
    }

    /**
     * Register the "farazsms" notification channel so a notification's via()
     * can return the channel name, the way the README documents it.
     *
     * Guarded by class_exists because illuminate/notifications is only a
     * suggested dependency — apps that use the Facade alone must not pay for it.
     */
    protected function registerNotificationChannel(): void
    {
        if (! class_exists(ChannelManager::class)) {
            return;
        }

        Notification::resolved(function (ChannelManager $manager) {
            $manager->extend('farazsms', function ($app) {
                return $app->make(FarazsmsChannel::class);
            });
        });
    }
}
