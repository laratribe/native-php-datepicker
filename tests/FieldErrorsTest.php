<?php

use Illuminate\Support\MessageBag;
use Native\Mobile\Edge\CallbackRegistry;
use Native\Mobile\Edge\FieldErrors;
use Native\Mobile\Edge\NativeElementCollector;

afterEach(function () {
    NativeElementCollector::reset();
});

/** Props of the picker hydrated from Blade-style attrs, optionally while $bag is the screen's error bag. */
function pickerProps(array $attrs, ?MessageBag $bag = null): array
{
    $render = function () use ($attrs) {
        NativeElementCollector::reset();
        NativeElementCollector::leaf('laratribe_date_picker', $attrs);

        return NativeElementCollector::collect()->toArray(new CallbackRegistry)['props'] ?? [];
    };

    return $bag === null ? $render() : FieldErrors::using($bag, $render);
}

/** What `native:model="birthday"` precompiles to. */
function boundToField(string $field): array
{
    return ['_change' => "__syncProperty('{$field}')", 'sync-mode' => 'live'];
}

it('shows the bound field’s first validation message', function () {
    $bag = new MessageBag([
        'birthday' => ['The birthday field is required.', 'Second message.'],
        'name' => ['Wrong field.'],
    ]);

    $props = pickerProps([...boundToField('birthday'), 'supporting' => 'Helper'], $bag);

    expect($props['is_error'] ?? null)->toBeTrue()
        ->and($props['supporting'] ?? null)->toBe('The birthday field is required.');
});

it('binds by error-for when there is no native:model', function () {
    $props = pickerProps(['error-for' => 'starts_at'], new MessageBag(['starts_at' => 'Pick a start date.']));

    expect($props['is_error'] ?? null)->toBeTrue()
        ->and($props['supporting'] ?? null)->toBe('Pick a start date.');
});

it('leaves the picker alone when its field has no message', function () {
    $props = pickerProps([...boundToField('name'), 'supporting' => 'Helper'], new MessageBag(['birthday' => 'Bad.']));

    expect($props)->not->toHaveKey('is_error')
        ->and($props['supporting'] ?? null)->toBe('Helper');
});

it('lets an authored error win over a bound message', function () {
    $props = pickerProps(
        [...boundToField('birthday'), 'error' => true, 'supporting' => 'Authored'],
        new MessageBag(['birthday' => 'Bad.'])
    );

    expect($props['is_error'] ?? null)->toBeTrue()
        ->and($props['supporting'] ?? null)->toBe('Authored');
});

it('shows nothing outside a validating screen', function () {
    $props = pickerProps([...boundToField('birthday'), 'supporting' => 'Helper']);

    expect($props)->not->toHaveKey('is_error')
        ->and($props['supporting'] ?? null)->toBe('Helper');
});

it('serializes disabled, and leaves it off by default', function () {
    expect(pickerProps(['disabled' => true])['disabled'] ?? null)->toBeTrue()
        ->and(pickerProps(['disabled' => 'false'])['disabled'] ?? null)->toBeFalse()
        ->and(pickerProps([]))->not->toHaveKey('disabled');
});
