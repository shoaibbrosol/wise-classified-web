<?php

namespace extras\plugins\faysalbank;

use extras\plugins\faysalbank\Faysalbank;
use Illuminate\Support\ServiceProvider;
class FaysalbankServiceProvider extends ServiceProvider
{
    /**
     * Perform post-registration booting of services.
     *
     * @return void
     */
    public function boot(): void
    {
        // Load plugin views
        $this->loadViewsFrom(realpath(__DIR__ . '/resources/views'), 'payment');

        // Load plugin languages files
        $this->loadTranslationsFrom(realpath(__DIR__ . '/lang'), 'faysalbank');

        // Merge plugin config
        $this->mergeConfigFrom(realpath(__DIR__ . '/config.php'), 'payment');
    }

    /**
     * Register any package services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->app->bind('faysalbank', fn () => new Faysalbank());
    }
}