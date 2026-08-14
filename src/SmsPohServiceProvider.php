<?php

namespace SmsPoh\LaravelNotification;

use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\ServiceProvider;

final class SmsPohServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SmsPohClient::class, function (): SmsPohClient {
            $key = config('services.smspoh.key');
            $secret = config('services.smspoh.secret');
            $token = $key && $secret ? base64_encode("{$key}:{$secret}") : config('services.smspoh.token');

            return new SmsPohClient(
                token: $token,
                endpoint: config('services.smspoh.endpoint', SmsPohClient::DEFAULT_ENDPOINT),
                timeout: (int) config('services.smspoh.timeout', 10),
            );
        });

        Notification::resolved(function (ChannelManager $manager): void {
            $manager->extend('smspoh', fn ($app): SmsPohChannel => new SmsPohChannel(
                $app->make(SmsPohClient::class),
                $app['config']->get('services.smspoh.from'),
            ));
        });
    }
}
