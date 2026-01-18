# Changelog

All notable changes to **Laravel Pure Alert** will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/)
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [Unreleased]

---

## [1.0.0] — 2025-12-30

### Added

- First stable public release 🎉
- Elegant SweetAlert-style modal alerts for Laravel
- Support for **Tailwind** and **Bootstrap**
- **Light / Dark / Auto** theme modes
- Drop-in Blade components:
  - `<x-alert::tailwind.alert />`
  - `<x-alert::bootstrap.alert />`
- Global helper:
  - `alert()->success()`, `warning()`, `danger()`, `info()`
- Optional **confirm-delete modals**
- Published config file: `config/alert.php`
- Published stylesheet: `public/vendor/laravel-pure-alert/alert.css`
- Works seamlessly with **Jetstream**, **Livewire**, **Sail**, etc.
- Works automatically with AlpineJS when already installed
  (Jetstream, Livewire UI, Filament, WireUI, etc.)

---

## Legend

### Added

New features.

### Changed

Updates or improvements to existing functionality.

### Fixed

Bug fixes.

### Security

Security-related changes.
