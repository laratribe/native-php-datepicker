<?php

namespace Laratribe\DatePicker;

use Illuminate\Support\ServiceProvider;

class DatePickerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/date-picker.php', 'date-picker');
    }

    public function boot(): void
    {
        // NOTE: unlike the web-view version, we do NOT call Blade::component() here.
        // The `laratribe_date_picker` EDGE element is registered automatically at PHP
        // boot from nativephp.json's `components` array, and the native Kotlin/Swift
        // renderers are wired in by the platform compilers at build time
        // (php artisan native:run). See nativephp.json in this package.

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/date-picker.php' => config_path('date-picker.php'),
            ], 'date-picker-config');
        }
    }
}
