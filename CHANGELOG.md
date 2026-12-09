# Changelog

## Unreleased

- Supports `nativephp/mobile-ui` `^0.9`, `^0.10` and `^0.11` (the latest release and the two before it).
- Supports PHP 8.3 and later.
- README: replaced the badges with plain text, because they broke the
  NativePHP plugin details page.
- Tests register the element before the app boots, as nativephp/mobile 4.9
  locks the element registry after boot. CI now also runs against each
  supported mobile-ui version.

## 1.1.0

- Requires PHP `^8.3` (as nativephp/mobile 4.7 does), `nativephp/mobile` `^4.7` and `nativephp/mobile-ui` `^0.9`. The 4.7 line
  includes the 4.6.1 bridge security fix (GHSA-27jx-7m9x-fx5c).
- Validation errors: on a screen using `ValidatesInput`, the picker shows the
  first message for its `native:model` field (or `error-for`). The trigger field
  gets a destructive border, the message replaces `supporting`, and the message
  is used as the a11y hint. This uses mobile-ui's `ShowsFieldErrors`, the same
  rule its own form controls follow.
- New `supporting`, `error` and `disabled` attributes on both platforms.
- The test suite now runs on its own using Orchestra Testbench and Pest 3–5.

## 1.0.0

- Initial release: a native date picker EDGE component for NativePHP Mobile v4,
  `<native:laratribe-date-picker>` (element type `laratribe_date_picker`).
- Two modes via `mode`: `compact` (default) shows a month calendar grid
  (SwiftUI `.graphical` on iOS, Material3 `DatePicker` on Android), and
  `wheel` shows a day / month / year drum.
- Two presentations via `presentation`: `field` (default) opens the picker in
  a sheet / dialog from a trigger field, `inline` draws it in the layout.
- `native:model` binding plus `on-change`, `on-done` and `on-cancel` events.
- `min-date`, `max-date`, `year-start`, `year-end`, `timezone`, `format` and
  `locale` support, plus Native UI theme colours and size options.
- Config at `config/date-picker.php` (publish tag `date-picker-config`).
- Requires `nativephp/mobile-ui` `^0.8`.
