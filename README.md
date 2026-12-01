# Notification Control System (`devspinotek/notification-control`)

A reusable multi-channel Notification Control System for Laravel applications. Manage notification documentation, channel toggles (`mail`, `database`, `whatsapp`), multi-channel previews, sandbox email redirection, test dispatches, and recent delivery logs from a single dashboard.

## Features

- **Notification Catalog & Auto-Discovery**: Register notifications explicitly in config or auto-discover `Mailables` / `Notifications` via the `#[NotificationMeta]` PHP attribute.
- **Channel Policy Matrix**: Enable or disable specific delivery channels per notification at runtime without editing code.
- **Multi-Channel Previewer**: Preview rendered emails, in-app (`database`) payloads, and WhatsApp message templates before sending.
- **Smart Dispatcher & Sandbox Mode**: Supports `async` (queue), `sync` (`defer`), and `now` delivery modes, plus optional sandbox email redirection on non-production environments.
- **Pluggable WhatsApp Driver**: Ships with a default log driver (`LogWhatsAppDriver`) and a `WhatsAppDriverInterface` contract for custom gateways.
- **Recent Activity Log**: Automatically records sent `Mail` and `Notification` events for quick verification.

## Requirements

- PHP `^8.2`
- Laravel `^11.0`, `^12.0`, or `^13.0`

## Installation

Add the Git repository to your application's `composer.json`:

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

Install the package via Composer:

```bash
composer require devspinotek/notification-control:^1.0
```

### Publish Configuration & Views

Publish the configuration file so you can customize routes, layout, channels, and your notification catalog:

```bash
php artisan vendor:publish --tag=notification-control-config
```

Or run the install command (which also accepts `--views` if you want to customize the dashboard Blade templates):

```bash
php artisan notification-control:install
php artisan notification-control:install --views
```

You can also publish views directly with:

```bash
php artisan vendor:publish --tag=notification-control-views
```

## Quick Usage

Dispatch emails, Laravel notifications, and WhatsApp messages through `NotificationDispatcher` so channel policies and dispatch modes are applied automatically:

```php
use Devspinotek\NotificationControl\Support\NotificationDispatcher;

// Policy key is automatically resolved from the Mailable/Notification class
NotificationDispatcher::send($user->email, new OrderPaidMail($order));
NotificationDispatcher::notify($user, new InvoiceIssuedNotification($invoice));

// Explicit WhatsApp dispatch with notification key
NotificationDispatcher::sendWhatsApp(
    $user->phone,
    "Hello {$user->name}, your order #{$order->number} has been confirmed.",
    ['order_id' => $order->id],
    'order-paid'
);
```

## Documentation

| Topic | Guide |
| --- | --- |
| Publishing & customizing `config/notification-control.php`, routes, layout, and channels | [Configuration Guide](docs/configuration.md) |
| Catalog entries, `#[NotificationMeta]`, dispatcher API, and custom WhatsApp drivers | [Integration Guide](docs/integration.md) |

## License

This package is open-sourced software licensed under the [MIT license](LICENSE).
