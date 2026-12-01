# Integration Guide

## Registering Notifications in the Catalog

### Option 1: Explicit Config Entry (`config/notification-control.php`)

Registering notifications in `catalog` gives you full control over titles, categories, trigger descriptions, and sample builders for previewing Mailables/Notifications with required constructor parameters:

```php
use App\Mail\OrderPaidMail;
use App\Support\NotificationSamples;

'catalog' => [
    'order-paid' => [
        'class' => OrderPaidMail::class,
        'title' => 'Order Payment Confirmed',
        'category' => 'Orders',
        'trigger' => 'Sent automatically when a customer completes payment.',
        'called_in' => 'OrderController@markAsPaid',
        'channels' => ['mail', 'whatsapp'],
        'sample' => [NotificationSamples::class, 'orderPaid'],
        'whatsapp_preview' => "Hello Customer,\nYour payment has been received.",
    ],
],
```

### Option 2: Auto-Discovery with `#[NotificationMeta]`

Any Mailable or Notification inside `discovery_paths` is automatically listed. Add the `NotificationMeta` attribute to document it right on the class:

```php
use Devspinotek\NotificationControl\Attributes\NotificationMeta;
use Illuminate\Mail\Mailable;

#[NotificationMeta(
    title: 'Welcome Email',
    category: 'Auth',
    trigger: 'Sent after a new user registers.',
    calledIn: 'RegisteredUserController@store',
    channels: ['mail'],
)]
class WelcomeMail extends Mailable
{
    //
}
```

## Dispatching Notifications with Policy Enforcement

When calling `NotificationDispatcher::send()` or `NotificationDispatcher::notify()`, the dispatcher automatically resolves the catalog key from the Mailable/Notification class name (or you can pass `$notificationKey` explicitly):

```php
use Devspinotek\NotificationControl\Support\NotificationDispatcher;

// Uses resolved key from catalog/class basename and respects ChannelPolicyStore
NotificationDispatcher::send($user->email, new OrderPaidMail($order));
NotificationDispatcher::notify($user, new InvoiceIssuedNotification($invoice));

// Force immediate delivery regardless of default mode
NotificationDispatcher::send($user->email, new OrderPaidMail($order), forceMode: 'now');
```

## Implementing a Custom WhatsApp Driver

By default, WhatsApp dispatches write to the application log via `LogWhatsAppDriver`. Bind your own gateway implementation in `AppServiceProvider::register()`:

```php
use Devspinotek\NotificationControl\Contracts\WhatsAppDriverInterface;

class MyWhatsAppDriver implements WhatsAppDriverInterface
{
    public function send(string $phone, string $message, array $context = []): bool
    {
        // Call your WhatsApp provider API here
        return true;
    }
}

// In AppServiceProvider::register():
$this->app->bind(WhatsAppDriverInterface::class, MyWhatsAppDriver::class);
```

## Artisan CLI Commands

List all registered and auto-discovered notifications in the terminal:

```bash
php artisan notification:catalog
```

Publish configuration (and optionally views):

```bash
php artisan notification-control:install
php artisan notification-control:install --views
```
