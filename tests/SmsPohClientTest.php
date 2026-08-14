<?php

namespace SmsPoh\LaravelNotification\Tests;

use Illuminate\Support\Facades\Http;
use SmsPoh\LaravelNotification\Exceptions\SmsPohRequestFailed;
use SmsPoh\LaravelNotification\SmsPohClient;

final class SmsPohClientTest extends TestCase
{
    private const ENDPOINT = 'https://sms.example.test/send';

    public function test_it_wraps_unsuccessful_api_responses(): void
    {
        Http::fake([self::ENDPOINT => Http::response(['message' => 'Invalid sender'], 422)]);

        try {
            (new SmsPohClient('token', self::ENDPOINT))->send(['message' => 'Hello']);
            self::fail('The request should have failed.');
        } catch (SmsPohRequestFailed $exception) {
            self::assertSame(422, $exception->getCode());
            self::assertSame('SmsPoh rejected the request with HTTP 422.', $exception->getMessage());
        }
    }

    public function test_it_wraps_connection_failures(): void
    {
        Http::fake([self::ENDPOINT => Http::failedConnection('Connection refused')]);

        try {
            (new SmsPohClient('token', self::ENDPOINT))->send(['message' => 'Hello']);
            self::fail('The request should have failed.');
        } catch (SmsPohRequestFailed $exception) {
            self::assertSame(0, $exception->getCode());
            self::assertSame('Unable to connect to SmsPoh.', $exception->getMessage());
        }
    }
}
