<?php

namespace Rayhan\Settings;

use Illuminate\Support\ServiceProvider;
use Rayhan\Settings\Services\SettingsManager;

class SettingsServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('settings', function () {
            return new SettingsManager();
        });
    }

    public function boot()
    {
        // Publish migrations
        $this->publishes([
            __DIR__ . '/../database/migrations/' => database_path('migrations')
        ], 'migrations');

        // Publish config
        $this->publishes([
            __DIR__ . '/../config/settings.php' => config_path('settings.php')
        ], 'config');

        // Publish views
        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/settings'),
        ], 'views');

        // Publish all assets (default behavior when no tag is specified)
        $this->publishes([
            __DIR__ . '/../database/migrations/' => database_path('migrations'),
            __DIR__ . '/../config/settings.php' => config_path('settings.php'),
            __DIR__ . '/../resources/views' => resource_path('views/vendor/settings'),
        ]);

        // Load routes
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        // Load views (if any settings UI)
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'settings');
    }
}
