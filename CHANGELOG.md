# Changelog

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
