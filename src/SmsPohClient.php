<?php

namespace SmsPoh\LaravelNotification;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use SmsPoh\LaravelNotification\Exceptions\SmsPohRequestFailed;

final class SmsPohClient
{
    public const DEFAULT_ENDPOINT = 'https://v3.smspoh.com/api/rest/send';

    public function __construct(
        private readonly ?string $token,
        private readonly string $endpoint = self::DEFAULT_ENDPOINT,
        private readonly int $timeout = 10,
    ) {}

    /** @param array<string, mixed> $payload
     *  @return array<string, mixed>
     */
    public function send(array $payload): array
    {
        try {
            return Http::acceptJson()
                ->withToken((string) $this->token)
                ->timeout($this->timeout)
                ->post($this->endpoint, $payload)
                ->throw()
                ->json();
        } catch (RequestException $exception) {
            throw SmsPohRequestFailed::rejected($exception);
        } catch (ConnectionException $exception) {
            throw SmsPohRequestFailed::unreachable($exception);
        }
    }
}
