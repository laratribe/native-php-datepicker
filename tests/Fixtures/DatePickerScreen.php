<?php

namespace Laratribe\DatePicker\Tests\Fixtures;

use Illuminate\View\View;
use Native\Mobile\Edge\NativeComponent;

class DatePickerScreen extends NativeComponent
{
    public string $date = '2026-07-16';

    public function onDateDone(string $value): void
    {
        $this->date = $value;
    }

    public function render(): View
    {
        return view('date-picker-test::screen');
    }
}
