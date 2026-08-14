<?php

namespace SmsPoh\LaravelNotification\Tests;

use PHPUnit\Framework\TestCase;
use SmsPoh\LaravelNotification\SmsPohMessage;

final class SmsPohMessageTest extends TestCase
{
    public function test_it_builds_a_complete_api_payload_without_mutating_the_original_message(): void
    {
        $original = SmsPohMessage::create('  Hello, Myanmar  ');
        $message = $original
            ->from('ACME')
            ->test()
            ->clientReference('invoice-42')
            ->scheduledAt('2026-08-15 09:00:00')
            ->encrypt()
            ->encryptKey('secret')
            ->unicode()
            ->deliveryReceiptUrl('https://app.example.test/sms-receipts');

        self::assertSame([
            'from' => 'ACME',
            'to' => ['959123456789', '959987654321'],
            'message' => 'Hello, Myanmar',
            'test' => true,
            'clientReference' => 'invoice-42',
            'scheduledAt' => '2026-08-15 09:00:00',
            'encrypt' => 1,
            'encryptKey' => 'secret',
            'unicode' => 1,
            'deliveryReceiptUrl' => 'https://app.example.test/sms-receipts',
        ], $message->toPayload(['959123456789', '959987654321'], 'DEFAULT'));

        self::assertSame('Hello, Myanmar', $original->toPayload('959123456789', 'DEFAULT')['message']);
        self::assertSame('DEFAULT', $original->toPayload('959123456789', 'DEFAULT')['from']);
    }

    public function test_it_preserves_explicit_false_options_and_omits_unset_options(): void
    {
        $payload = SmsPohMessage::create('Hello')
            ->test(false)
            ->encrypt(false)
            ->unicode(false)
            ->toPayload('959123456789', null);

        self::assertSame([
            'to' => '959123456789',
            'message' => 'Hello',
            'test' => false,
            'encrypt' => 0,
            'unicode' => 0,
        ], $payload);
    }
}
