# Notification Control System (`devspinotek/notification-control`)

Package Laravel reusable untuk mengelola **katalog notifikasi**, **kebijakan aktif/nonaktif per channel (`mail`, `database`, `whatsapp`)**, **multi-channel preview**, **sandbox email redirect**, **uji kirim (test send)**, dan **log aktivitas pengiriman**.

---

## Instalasi Multi-Project (via Git VCS / SemVer)

Tambahkan repository Git pada `composer.json` project host:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/Spinotek-Organization/notification-control"
        }
    ],
    "require": {
        "devspinotek/notification-control": "^1.0"
    }
}
```

Lalu jalankan:

```bash
composer require devspinotek/notification-control:^1.0
php artisan vendor:publish --tag=notification-control-config
```

---

## Konfigurasi Host (`config/notification-control.php`)

- **`route`**: Atur `prefix`, `name_prefix`, dan `middleware` (mis. `['web', 'auth', 'role:super admin']`).
- **`layout`**:
  - `null` → memakai tampilan standalone HTML bawaan package.
  - `'backend-layout'` (atau nama Blade component layout milik host) → merender UI di dalam `<x-dynamic-component :component="$layout">`.
- **`dispatch`**:
  - `mode`: `async` (queue), `sync` (`defer` setelah response), atau `now` (langsung).
  - `sandbox.redirect_email_to`: bila diisi dan `!app()->isProduction()`, seluruh email dibelokkan ke alamat sandbox.
- **`catalog`**: Daftarkan metadata + `sample` builder untuk tiap `Mailable` / `Notification`, atau gunakan attribute `#[NotificationMeta]` pada class untuk auto-discovery dari `discovery_paths`.

---

## Penggunaan

### 1. Mengirim Email & Notification melalui `NotificationDispatcher`

```php
use Devspinotek\NotificationControl\Support\NotificationDispatcher;

// Policy channel otomatis dicocokkan dengan class Mailable/Notification di catalog
NotificationDispatcher::send($user->email, new EventRegistrationApprovedMail($event, $user));
NotificationDispatcher::notify($user, new CourseLessonPublished($course, $lesson));

// Kirim WhatsApp (bind WhatsAppDriverInterface di AppServiceProvider host)
NotificationDispatcher::sendWhatsApp($user->phone, 'Pendaftaran Anda disetujui.', [
    'user_id' => $user->id,
], 'event-registration-approved');
```

### 2. Custom Driver WhatsApp di Project Host

```php
use Devspinotek\NotificationControl\Contracts\WhatsAppDriverInterface;

$this->app->bind(WhatsAppDriverInterface::class, MyWhatsAppGatewayDriver::class);
```

### 3. Perintah Artisan

```bash
php artisan notification:catalog
```
