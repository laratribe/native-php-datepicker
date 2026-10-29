<?php

namespace Laratribe\DatePicker\Tests\Fixtures;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

class DefaultToTodayOptInScreen extends NativeComponent
{
    public function render(): View
    {
        return view('date-picker-test::default-to-today-opt-in');
    }
}
