# Laravel Pure Alert

[![Latest Version](https://img.shields.io/github/v/release/Vanni7544/laravel-pure-alert)](https://github.com/Vanni7544/laravel-pure-alert/releases)
[![License](https://img.shields.io/github/license/Vanni7544/laravel-pure-alert)](LICENSE)
[![Laravel](https://img.shields.io/badge/Laravel-10%2B-red)](https://laravel.com)

Modali eleganti in stile SweetAlert per Laravel — con supporto **Tailwind o Bootstrap**, **tema Chiaro / Scuro / Automatico** e una **API Blade semplice e pulita**.

✔ Nessuna libreria JS esterna pesante  
✔ Funziona con qualsiasi layout Laravel  
✔ Utilizzo immediato tramite componenti Blade  
✔ Conferma eliminazione opzionale  
✔ CSS completamente personalizzabile  
✔ Compatibile con Sail, Jetstream, Livewire, ecc.

---

## Perché Laravel Pure Alert?

Laravel Pure Alert fornisce alert e conferme **nativi Blade**
senza dipendenze JavaScript esterne.

Niente SweetAlert.  
Niente Alpine.  
Niente Vue.  
Solo componenti Blade.

Progettato per pannelli backend e temi amministrativi.

---

## Quando usarlo?

✔ Dashboard backend  
✔ Pannelli di amministrazione  
✔ Conferme CRUD  
✖ Modali marketing  
✖ Animazioni frontend

---

## 🛠 Requisiti

- PHP 8.2+
- Laravel 10+
- Composer

---

## 📦 Installazione

Installa il pacchetto:

```bash
composer require vanni/laravel-pure-alert
```

### AlpineJS

Laravel Pure Alert utilizza AlpineJS per le transizioni.

Se la tua applicazione utilizza già AlpineJS (Jetstream, Livewire UI, Filament, WireUI ecc.)
**non caricarlo una seconda volta**.

In caso contrario, includilo manualmente:

```html
<script src="//unpkg.com/alpinejs" defer></script>
```

---

### CSS (opzionale – solo se vuoi personalizzarlo)

```bash
php artisan vendor:publish --tag=alert-css
```

Se ripubblichi dopo modifiche:

```bash
php artisan vendor:publish --tag=alert-css --force
```

---

### Pubblicare il file di configurazione (opzionale)

```bash
php artisan vendor:publish --tag=alert-config
```

---

### Se il tuo progetto NON ha ancora un layout Blade

Aggiungi questo al tuo layout principale:

```html
<html @if($alertMode !== 'auto') data-alert-mode="{{ $alertMode }}" @endif>
```

---

## 🚀 Esempio di utilizzo

```php
alert()->success('Perfetto', 'Funziona!');
return back();
```

---

## Versione commerciale

La versione commerciale include:

- Documentazione estesa (PDF)
- Guide di installazione
- Supporto prioritario

👉 Disponibile su Gumroad – daghini.gumroad.com/l/hnziix

---

> **Nota legale:**  
> Questo software è commerciale e proprietario.  
> La redistribuzione del codice sorgente non è consentita.  
>
> **La versione inglese di questa documentazione è quella legalmente valida.**
