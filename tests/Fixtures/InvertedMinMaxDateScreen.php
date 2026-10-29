<?php

namespace Laratribe\DatePicker\Tests\Fixtures;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

class InvertedMinMaxDateScreen extends NativeComponent
{
    public function render(): View
    {
        return view('date-picker-test::inverted-min-max-date');
    }
}
