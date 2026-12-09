<?php

namespace Laratribe\DatePicker\Tests;

use Illuminate\Support\Facades\Blade;
use Laratribe\DatePicker\Components\DatePicker as DatePickerComponent;
use Laratribe\DatePicker\DatePickerServiceProvider;
use Laratribe\DatePicker\Elements\DatePicker;
use Native\Mobile\Edge\ElementRegistry;
use Native\Mobile\NativeServiceProvider;
use Native\Mobile\UI\NativeUIServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            NativeServiceProvider::class,
            NativeUIServiceProvider::class,
            DatePickerServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        // In an app, core reads nativephp.json from vendor/ through its
        // PluginRegistry while the app boots. This package isn't installed
        // into vendor/ while its own suite runs, so register the component
        // here instead. It has to happen before boot: from nativephp/mobile
        // 4.9 the element registry is locked once the app has booted.
        ElementRegistry::register('laratribe_date_picker', DatePicker::class);
    }

    protected function setUp(): void
    {
        parent::setUp();

        Blade::component('native-laratribe-date-picker', DatePickerComponent::class);
    }
}
