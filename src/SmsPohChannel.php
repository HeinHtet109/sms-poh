<?php

namespace SmsPoh\LaravelNotification;

use Illuminate\Notifications\Notification;
use SmsPoh\LaravelNotification\Exceptions\SmsPohMessageTooLong;
use UnexpectedValueException;

final class SmsPohChannel
{
    public function __construct(
        private readonly SmsPohClient $client,
        private readonly ?string $defaultFrom,
    ) {}

    /** @return array<string, mixed>|null */
    public function send(mixed $notifiable, Notification $notification): ?array
    {
        $recipients = $notifiable->routeNotificationFor('smspoh', $notification);

        if (blank($recipients)) {
            return null;
        }

        $message = $notification->toSmspoh($notifiable);
        $message = is_string($message) ? SmsPohMessage::create($message) : $message;

        if (! $message instanceof SmsPohMessage) {
            throw new UnexpectedValueException('toSmspoh() must return a string or SmsPohMessage.');
        }

        if ($message->length() > SmsPohMessage::MAX_LENGTH) {
            throw SmsPohMessageTooLong::forLimit(SmsPohMessage::MAX_LENGTH);
        }

        return $this->client->send($message->toPayload($recipients, $this->defaultFrom));
    }
}
