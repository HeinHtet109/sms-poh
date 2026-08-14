<?php

namespace SmsPoh\LaravelNotification\Exceptions;

use RuntimeException;

final class SmsPohMessageTooLong extends RuntimeException
{
    public static function forLimit(int $limit): self
    {
        return new self("SmsPoh messages may not exceed {$limit} characters.");
    }
}
