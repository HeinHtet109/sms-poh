<?php

namespace SmsPoh\LaravelNotification\Tests;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use SmsPoh\LaravelNotification\Exceptions\SmsPohMessageTooLong;
use SmsPoh\LaravelNotification\SmsPohMessage;

final class SmsPohChannelTest extends TestCase
{
    public function test_it_sends_a_laravel_notification_through_the_http_facade(): void
    {
        config()->set('services.smspoh', [
            'token' => 'test-token',
            'from' => 'ACME',
            'endpoint' => 'https://sms.example.test/send',
        ]);
        Http::fake(['https://sms.example.test/send' => Http::response(['id' => 'message-1'])]);

        Notification::route('smspoh', '959123456789')->notify(new class extends \Illuminate\Notifications\Notification
        {
            public function via(object $notifiable): array
            {
                return ['smspoh'];
            }

            public function toSmspoh(object $notifiable): SmsPohMessage
            {
                return SmsPohMessage::create('Your verification code is 123456')->unicode();
            }
        });

        Http::assertSent(function (Request $request): bool {
            return $request->url() === 'https://sms.example.test/send'
                && $request->hasHeader('Authorization', 'Bearer test-token')
                && $request['from'] === 'ACME'
                && $request['to'] === '959123456789'
                && $request['unicode'] === 1;
        });
    }

    public function test_it_accepts_a_plain_string_from_the_notification(): void
    {
        config()->set('services.smspoh', [
            'token' => 'test-token',
            'from' => 'ACME',
            'endpoint' => 'https://sms.example.test/send',
        ]);
        Http::fake(['https://sms.example.test/send' => Http::response(['id' => 'message-2'])]);

        Notification::route('smspoh', '959111222333')->notify(new class extends \Illuminate\Notifications\Notification
        {
            public function via(object $notifiable): array
            {
                return ['smspoh'];
            }

            public function toSmspoh(object $notifiable): string
            {
                return 'A plain text message';
            }
        });

        Http::assertSent(fn (Request $request): bool => $request['message'] === 'A plain text message'
            && $request['test'] === false
            && ! array_key_exists('unicode', $request->data()));
    }

    public function test_it_does_not_make_a_request_without_a_recipient(): void
    {
        Http::fake();

        Notification::send(new class
        {
            public function routeNotificationFor(string $channel): null
            {
                return null;
            }
        }, new class extends \Illuminate\Notifications\Notification
        {
            public function via(object $notifiable): array
            {
                return ['smspoh'];
            }

            public function toSmspoh(object $notifiable): string
            {
                return 'Not delivered';
            }
        });

        Http::assertNothingSent();
    }

    public function test_it_rejects_messages_above_the_sms_poh_limit_before_sending(): void
    {
        Http::fake();
        $this->expectException(SmsPohMessageTooLong::class);

        Notification::route('smspoh', '959111222333')->notify(new class extends \Illuminate\Notifications\Notification
        {
            public function via(object $notifiable): array
            {
                return ['smspoh'];
            }

            public function toSmspoh(object $notifiable): SmsPohMessage
            {
                return SmsPohMessage::create(str_repeat('a', SmsPohMessage::MAX_LENGTH + 1));
            }
        });

        Http::assertNothingSent();
    }
}
