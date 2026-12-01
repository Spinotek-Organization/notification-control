# Configuration Guide

After running `php artisan vendor:publish --tag=notification-control-config` (or `php artisan notification-control:install`), Laravel copies the configuration file to `config/notification-control.php`.

## Route Settings

Control the URL prefix, route name prefix, and authorization middleware protecting the dashboard:

```php
'route' => [
    'prefix' => 'backend/notification-control',
    'name_prefix' => 'admin.notification-control.',
    'middleware' => ['web', 'auth', 'role:super admin'],
],
```

## Layout Wrapper

Choose between the package's built-in standalone UI or an existing Blade component layout in your host application:

```php
// null => standalone HTML UI (works out of the box with zero host dependencies)
// 'backend-layout' or 'layouts.console' => wraps content via <x-dynamic-component>
'layout' => null,
'layout_attributes' => [
    // Optional Blade component attributes passed to your host layout component
    // 'title' => 'Notification Control',
],
```

## Dispatch Mode & Sandbox

```php
'dispatch' => [
    // Supported values: 'async' (queued), 'sync' (deferred after response), 'now' (immediate)
    'mode' => env('MAIL_DISPATCH_MODE', 'async'),

    'sandbox' => [
        // When set and !app()->isProduction(), all outgoing emails redirect to this address
        'redirect_email_to' => env('NOTIFICATION_SANDBOX_EMAIL'),
    ],
],
```

## Channels & Discovery

Customize available delivery channels, auto-discovery directories, JSON policy storage path, and activity cache settings:

```php
'channels' => [
    'mail' => ['label' => 'Email', 'icon' => 'fas fa-envelope'],
    'database' => ['label' => 'In-App', 'icon' => 'fas fa-bell'],
    'whatsapp' => ['label' => 'WhatsApp', 'icon' => 'fab fa-whatsapp'],
],

'discovery_paths' => [
    app_path('Mail'),
    app_path('Notifications'),
],

'policy_storage_path' => storage_path('app/notification-control-policies.json'),

'activity_log' => [
    'enabled' => true,
    'max_entries' => 50,
    'cache_key' => 'notification_control.recent_activity',
],
```

## Customizing Views

If you need full control over the Blade markup, publish the views to `resources/views/vendor/notification-control`:

```bash
php artisan vendor:publish --tag=notification-control-views
```
