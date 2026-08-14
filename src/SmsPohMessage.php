<?php

namespace SmsPoh\LaravelNotification;

/**
 * A value object describing a message accepted by the SmsPoh send endpoint.
 */
final class SmsPohMessage
{
    public const MAX_LENGTH = 918;

    private function __construct(
        private readonly string $body,
        private readonly ?string $from = null,
        private readonly bool $test = false,
        private readonly ?string $clientReference = null,
        private readonly ?string $scheduledAt = null,
        private readonly ?bool $encrypt = null,
        private readonly ?string $encryptKey = null,
        private readonly ?bool $unicode = null,
        private readonly ?string $deliveryReceiptUrl = null,
    ) {}

    public static function create(string $body = ''): self
    {
        return new self($body);
    }

    public function content(string $body): self
    {
        return $this->with(body: $body);
    }

    public function from(string $from): self
    {
        return $this->with(from: $from);
    }

    public function test(bool $enabled = true): self
    {
        return $this->with(test: $enabled);
    }

    public function clientReference(string $reference): self
    {
        return $this->with(clientReference: $reference);
    }

    public function scheduledAt(string $dateTime): self
    {
        return $this->with(scheduledAt: $dateTime);
    }

    public function encrypt(bool $enabled = true): self
    {
        return $this->with(encrypt: $enabled);
    }

    public function encryptKey(string $key): self
    {
        return $this->with(encryptKey: $key);
    }

    public function unicode(bool $enabled = true): self
    {
        return $this->with(unicode: $enabled);
    }

    public function deliveryReceiptUrl(string $url): self
    {
        return $this->with(deliveryReceiptUrl: $url);
    }

    /** @return array<string, bool|string|string[]|null> */
    public function toPayload(string|array $recipients, ?string $defaultFrom): array
    {
        return array_filter([
            'from' => $this->from ?? $defaultFrom,
            'to' => $recipients,
            'message' => trim($this->body),
            'test' => $this->test,
            'clientReference' => $this->clientReference,
            'scheduledAt' => $this->scheduledAt,
            'encrypt' => $this->encrypt === null ? null : (int) $this->encrypt,
            'encryptKey' => $this->encryptKey,
            'unicode' => $this->unicode === null ? null : (int) $this->unicode,
            'deliveryReceiptUrl' => $this->deliveryReceiptUrl,
        ], static fn (mixed $value): bool => $value !== null);
    }

    public function length(): int
    {
        return mb_strlen($this->body);
    }

    /** @param array<string, mixed> $changes */
    private function with(mixed ...$changes): self
    {
        return new self(
            $changes['body'] ?? $this->body,
            $changes['from'] ?? $this->from,
            $changes['test'] ?? $this->test,
            $changes['clientReference'] ?? $this->clientReference,
            $changes['scheduledAt'] ?? $this->scheduledAt,
            $changes['encrypt'] ?? $this->encrypt,
            $changes['encryptKey'] ?? $this->encryptKey,
            $changes['unicode'] ?? $this->unicode,
            $changes['deliveryReceiptUrl'] ?? $this->deliveryReceiptUrl,
        );
    }
}
