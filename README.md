# SmsPoh Laravel Notification Channel

A standalone Laravel Notification channel for the SmsPoh v3 send API. The transport is Laravel's `Http` facade, so applications can configure, fake, and observe requests with the normal Laravel HTTP-client tools. This package does not require or expose Guzzle.

## Install

```bash
composer require smspoh/laravel-notification
```

Add SmsPoh settings to `config/services.php`:

```php
'smspoh' => [
    // Use either a token or your API credentials.
    'token' => env('SMSPOH_TOKEN'),
    'key' => env('SMSPOH_KEY'),
    'secret' => env('SMSPOH_SECRET'),
    'from' => env('SMSPOH_FROM'),
    'endpoint' => env('SMSPOH_ENDPOINT', 'https://v3.smspoh.com/api/rest/send'),
    'timeout' => 10,
],
```

When both `key` and `secret` are present, the package sends their base64-encoded `key:secret` value as the bearer token. Otherwise it uses `token`.

## Send a notification

```php
use Illuminate\Notifications\Notification;
use SmsPoh\LaravelNotification\SmsPohMessage;

final class LoginCode extends Notification
{
    public function via(object $notifiable): array
    {
        return ['smspoh'];
    }

    public function toSmspoh(object $notifiable): SmsPohMessage
    {
        return SmsPohMessage::create("Your login code is {$this->code}")
            ->unicode()
            ->clientReference((string) $this->attempt->id);
    }
}
```

Route the channel on your notifiable model:

```php
public function routeNotificationForSmspoh(): string
{
    return $this->phone;
}
```

For a simple notification, `toSmspoh()` may return a string. It may also return a `SmsPohMessage`, whose immutable methods support `from`, `test`, `clientReference`, `scheduledAt`, `encrypt`, `encryptKey`, `unicode`, and `deliveryReceiptUrl`.

## Test application notifications

```php
Http::fake(['https://v3.smspoh.com/*' => Http::response(['id' => 'fake-id'])]);

// Trigger the notification...

Http::assertSent(fn ($request) => $request['message'] === 'Your login code is 123456');
```

Messages longer than 918 characters are rejected before an HTTP request is made. Non-successful API responses and connection failures are surfaced as package exceptions.
