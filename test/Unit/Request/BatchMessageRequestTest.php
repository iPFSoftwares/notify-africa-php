<?php

declare(strict_types=1);

namespace NotifyAfrica\Sms\Test\Unit\Request;

use InvalidArgumentException;
use NotifyAfrica\Sms\Request\BatchMessageRequest;
use PHPUnit\Framework;

#[Framework\Attributes\CoversClass(BatchMessageRequest::class)]
final class BatchMessageRequestTest extends Framework\TestCase
{
    public function testItExposesOriginalValues(): void
    {
        $numbers = ['255700000000', '255700000001'];
        $request = new BatchMessageRequest($numbers, 'Hello', '137');

        self::assertSame($numbers, $request->getPhoneNumbers());
        self::assertSame('Hello', $request->getMessage());
        self::assertSame('137', $request->getSenderId());
    }

    public function testItGeneratesPayload(): void
    {
        $numbers = ['255700000000'];
        $request = new BatchMessageRequest($numbers, 'Hello', '137');

        self::assertSame([
            'phone_numbers' => $numbers,
            'message' => 'Hello',
            'sender_id' => '137',
        ], $request->toPayload());
    }

    public function testEmptyPhoneNumbersThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new BatchMessageRequest([], 'Hello', '137');
    }

    public function testInvalidPhoneNumberThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new BatchMessageRequest([''], 'Hello', '137');
    }
}
