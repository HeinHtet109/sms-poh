<?php

namespace SmsPoh\LaravelNotification\Exceptions;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use RuntimeException;

final class SmsPohRequestFailed extends RuntimeException
{
    public static function rejected(RequestException $exception): self
    {
        return new self(
            "SmsPoh rejected the request with HTTP {$exception->response->status()}.",
            $exception->response->status(),
            $exception,
        );
    }

    public static function unreachable(ConnectionException $exception): self
    {
        return new self('Unable to connect to SmsPoh.', 0, $exception);
    }
}
