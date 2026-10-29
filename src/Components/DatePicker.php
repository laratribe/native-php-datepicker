<?php

namespace Laratribe\DatePicker\Components;

use Native\Mobile\Edge\Components\Native\NativeBladeComponent;

class DatePicker extends NativeBladeComponent
{
    protected bool $isSelfClosing = true;

    protected function elementType(): string
    {
        return 'laratribe_date_picker';
    }
}
