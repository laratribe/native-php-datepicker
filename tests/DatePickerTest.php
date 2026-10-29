<?php

use Native\Mobile\Edge\TailwindParser;
use Native\Mobile\Testing\Native;
use Laratribe\DatePicker\Elements\DatePicker;
use Laratribe\DatePicker\Tests\Fixtures\AllCallbacksScreen;
use Laratribe\DatePicker\Tests\Fixtures\ClampedSizeScreen;
use Laratribe\DatePicker\Tests\Fixtures\DefaultTodayScreen;
use Laratribe\DatePicker\Tests\Fixtures\DefaultToTodayOptInScreen;
use Laratribe\DatePicker\Tests\Fixtures\FormatAliasScreen;
use Laratribe\DatePicker\Tests\Fixtures\InvalidModeScreen;
use Laratribe\DatePicker\Tests\Fixtures\InvertedMinMaxDateScreen;
use Laratribe\DatePicker\Tests\Fixtures\MinMaxDateScreen;
use Laratribe\DatePicker\Tests\Fixtures\MissingFormatTokenScreen;
use Laratribe\DatePicker\Tests\Fixtures\OnEventAliasScreen;
use Laratribe\DatePicker\Tests\Fixtures\ReversedYearRangeScreen;
use Laratribe\DatePicker\Tests\Fixtures\UnsupportedFormatTokenScreen;
use Laratribe\DatePicker\Tests\Fixtures\DatePickerScreen;

beforeEach(function () {
    $this->app['view']->addNamespace(
        'date-picker-test',
        __DIR__.'/Fixtures/views'
    );
});

it('renders the date picker with the props the screen passed', function () {
    Native::test(DatePickerScreen::class)
        ->assertElement('laratribe_date_picker', function ($node) {
            return $node['props']['value'] === '2026-07-16'
                && $node['props']['title'] === 'Select date'
                && $node['props']['year_start'] === 2020
                && $node['props']['year_end'] === 2035;
        });
});

it('registers the done callback so it resolves to an integer id', function () {
    Native::test(DatePickerScreen::class)
        ->assertElement('laratribe_date_picker', function ($node) {
            return is_int($node['props']['on_done']);
        });
});

it('defaults to the compact calendar shown behind a trigger field', function () {
    Native::test(DatePickerScreen::class)
        ->assertElement('laratribe_date_picker', function ($node) {
            $props = $node['props'];

            return $props['mode'] === 'compact'
                && $props['presentation'] === 'field'
                && $props['show_footer'] === false;
        });
});

it('serializes wheel mode drawn inline, with the footer on by default', function () {
    Native::test(ClampedSizeScreen::class)
        ->assertElement('laratribe_date_picker', function ($node) {
            $props = $node['props'];

            return $props['mode'] === 'wheel'
                && $props['presentation'] === 'inline'
                && $props['show_footer'] === true;
        });
});

it('serializes density-independent size defaults from config', function () {
    Native::test(DatePickerScreen::class)
        ->assertElement('laratribe_date_picker', function ($node) {
            $props = $node['props'];

            return $props['row_height'] === 44
                && $props['visible_items'] === 5
                && $props['wheel_height'] === 220;
        });
});

it('inherits Native UI theme colours when plugin theme keys are empty', function () {
    Native::test(DatePickerScreen::class)
        ->assertElement('laratribe_date_picker', function ($node) {
            $props = $node['props'];
            $theme = config('native-ui.theme.light');

            return $props['color_card'] === TailwindParser::resolveColorValue($theme['surface'])
                && $props['color_accent'] === TailwindParser::resolveColorValue($theme['primary']);
        });
});

it('normalizes a reversed year range instead of shipping it to native renderers', function () {
    // Regression test: Android's wheel renderer crashes with
    // IllegalArgumentException when year_start > year_end produces an empty
    // year list. The element must swap the values so year_start <= year_end
    // always holds, whatever order the attributes were written in.
    Native::test(ReversedYearRangeScreen::class)
        ->assertElement('laratribe_date_picker', function ($node) {
            $props = $node['props'];

            return $props['year_start'] === 2020
                && $props['year_end'] === 2035
                && $props['year_start'] <= $props['year_end'];
        });
});

it('throws for an invalid mode value', function () {
    Native::test(InvalidModeScreen::class);
})->throws(InvalidArgumentException::class, 'mode` must be one of [compact, wheel]');

it('throws for an invalid presentation value', function () {
    expect(fn () => DatePicker::make()->presentation('popover'))
        ->toThrow(InvalidArgumentException::class, 'presentation` must be one of [field, inline]');
});

it('clamps size props to their documented bounds', function () {
    Native::test(ClampedSizeScreen::class)
        ->assertElement('laratribe_date_picker', function ($node) {
            $props = $node['props'];

            return $props['visible_items'] === 7   // 9 clamps down to the nearest allowed value
                && $props['row_height'] === 80      // 500 clamps to the max
                && $props['selected_font'] === 32   // 100 clamps to the max
                && $props['muted_font'] === 10       // 1 clamps to the min
                && $props['card_padding'] === 48;    // 999 clamps to the max
        });
});

it('registers change, done, and cancel callbacks as integer ids', function () {
    Native::test(AllCallbacksScreen::class)
        ->assertElement('laratribe_date_picker', function ($node) {
            $props = $node['props'];

            return is_int($props['on_change'])
                && is_int($props['on_done'])
                && is_int($props['on_cancel']);
        });
});

it('resolves a human-friendly format alias to its PHP date() equivalent and native pattern', function () {
    Native::test(FormatAliasScreen::class)
        ->assertElement('laratribe_date_picker', function ($node) {
            $props = $node['props'];

            return $props['format'] === 'd-m-Y'
                && $props['pattern'] === 'dd-MM-yyyy'
                && $props['value'] === '16-07-2026';
        });
});

it('rejects sync modes other than live with a directive-specific message', function () {
    expect(fn () => DatePicker::make()->syncMode('blur'))
        ->toThrow(InvalidArgumentException::class, 'native:model.blur` sync mode');

    expect(fn () => DatePicker::make()->syncMode('lazy'))
        ->toThrow(InvalidArgumentException::class, 'native:model.lazy` sync mode');

    expect(fn () => DatePicker::make()->syncMode('debounce'))
        ->toThrow(InvalidArgumentException::class, 'native:model.debounce.Xms` sync mode');

    expect(DatePicker::make()->syncMode('live'))->toBeInstanceOf(DatePicker::class);
});

it('leaves value empty when nothing is bound at all, unless default-to-today is set', function () {
    Native::test(DefaultTodayScreen::class)
        ->assertElement('laratribe_date_picker', function ($node) {
            return $node['props']['value'] === '' && $node['props']['default_to_today'] === false;
        });
});

it('commits today when default-to-today is set and nothing is bound', function () {
    // Normalization runs in the configured timezone (UTC by default; see
    // DatePicker::normalize()), so assert against that rather than the
    // app timezone to avoid flakiness right around midnight.
    $today = (new DateTimeImmutable('today', new DateTimeZone('UTC')))->format('Y-m-d');

    Native::test(DefaultToTodayOptInScreen::class)
        ->assertElement('laratribe_date_picker', function ($node) use ($today) {
            return $node['props']['value'] === $today && $node['props']['default_to_today'] === true;
        });
});

it('rejects unsupported format tokens before they reach a device', function () {
    Native::test(UnsupportedFormatTokenScreen::class);
})->throws(InvalidArgumentException::class, 'unsupported token(s) [n]');

it('rejects a format missing a required Y/m/d token', function () {
    Native::test(MissingFormatTokenScreen::class);
})->throws(InvalidArgumentException::class, 'missing required token(s) [Y]');

it('accepts on-change/on-done/on-cancel as the documented alias for _change/_done/_cancel', function () {
    Native::test(OnEventAliasScreen::class)
        ->assertElement('laratribe_date_picker', function ($node) {
            $props = $node['props'];

            return is_int($props['on_change'])
                && is_int($props['on_done'])
                && is_int($props['on_cancel']);
        });
});

it('serializes min-date, max-date, and locale, and narrows year-start/year-end to match', function () {
    Native::test(MinMaxDateScreen::class)
        ->assertElement('laratribe_date_picker', function ($node) {
            $props = $node['props'];

            return $props['min_date'] === '2000-01-01'
                && $props['max_date'] === '2026-12-31'
                && $props['locale'] === 'fr-FR'
                // year-start/year-end were 1990/2040 but must be pulled in to
                // match the full-date bounds so the year wheel can't land on
                // a year the day/month wheels would then clamp out of.
                && $props['year_start'] === 2000
                && $props['year_end'] === 2026;
        });
});

it('throws when min-date is after max-date', function () {
    Native::test(InvertedMinMaxDateScreen::class);
})->throws(InvalidArgumentException::class, 'min-date` [2026-12-31] must not be after `max-date` [2000-01-01]');

