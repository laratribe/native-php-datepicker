<?php

namespace Laratribe\DatePicker\Tests\Fixtures;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

class FormatAliasScreen extends NativeComponent
{
    public string $date = '16-07-2026';

    public function render(): View
    {
        return view('date-picker-test::format-alias');
    }
}
