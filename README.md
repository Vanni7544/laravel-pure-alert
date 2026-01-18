# Laravel Pure Alert

[![Latest Version](https://img.shields.io/github/v/release/Vanni7544/laravel-pure-alert)](https://github.com/Vanni7544/laravel-pure-alert/releases)
[![License](https://img.shields.io/github/license/Vanni7544/laravel-pure-alert)](LICENSE)
[![Laravel](https://img.shields.io/badge/Laravel-10%2B-red)](https://laravel.com)

Elegant, SweetAlert-style modal alerts for Laravel — with **Tailwind or Bootstrap**, **Light / Dark / Auto theme**, and a **clean Blade-native API**.

✔ No external JS libraries  
✔ Works with any Laravel layout  
✔ Drop-in usage  
✔ Optional confirm-delete  
✔ Fully customizable CSS  
✔ Supports Sail, Jetstream, Livewire, etc.

---

## Why Laravel Pure Alert?

Laravel Pure Alert provides Blade-native alerts and confirmations
without JavaScript dependencies.

No SweetAlert.
No Alpine.
No Vue.
Just Blade components.

Designed for backend panels and admin themes.

---

## When should I use this?

✔ Backend dashboards  
✔ Admin panels  
✔ CRUD confirmations  
✖ Marketing modals  
✖ Frontend animations

---

## 🛠 Requirements

- PHP 8.2+
- Laravel 10+
- Composer

---

## 📦 Installation

Install the package:

```bash
composer require vanni/laravel-pure-alert
```

### AlpineJS

Laravel Pure Alert uses AlpineJS for transitions.

If your app already loads Alpine (Jetstream, Livewire UI, Filament, WireUI etc.)
**do NOT load it again**.

Otherwise, include it manually:

```html
<script src="//unpkg.com/alpinejs" defer></script>
```

---

### CSS (optional – only if you want to customize it)

```bash
php artisan vendor:publish --tag=alert-css
```

If you republish after edits:

```bash
php artisan vendor:publish --tag=alert-css --force
```

---

### Publish config (optional)

```bash
php artisan vendor:publish --tag=alert-config
```

---

### If your project does NOT have a layout file yet

Add this to your main Blade:

```html
<html @if($alertMode !== 'auto') data-alert-mode="{{ $alertMode }}" @endif>
```

---

## 🚀 Usage example

```php
alert()->success('Great', 'It works!');
return back();
```

---

## Commercial version

The commercial version includes:

- Extended documentation (PDF)
- Installation guides
- Priority support

👉 Available on Gumroad - daghini.gumroad.com/l/hnziix

---

> **Legal Note:**  
This software is commercial and proprietary.
Redistribution of the source code is not permitted.

The English version of this documentation is the legally valid version.
