<?php

declare(strict_types=1);

namespace NotifyAfrica\Sms\Test\Unit\Request;

use InvalidArgumentException;
use NotifyAfrica\Sms\Request\SingleMessageRequest;
use PHPUnit\Framework;

#[Framework\Attributes\CoversClass(SingleMessageRequest::class)]
final class SingleMessageRequestTest extends Framework\TestCase
{
    public function testItExposesOriginalValues(): void
    {
        $request = new SingleMessageRequest('255700000000', 'Hello', '137');

        self::assertSame('255700000000', $request->getPhoneNumber());
        self::assertSame('Hello', $request->getMessage());
        self::assertSame('137', $request->getSenderId());
    }

    public function testItGeneratesPayload(): void
    {
        $request = new SingleMessageRequest('255700000000', 'Hello', '137');

        self::assertSame([
            'phone_number' => '255700000000',
            'message' => 'Hello',
            'sender_id' => '137',
        ], $request->toPayload());
    }

    public function testInvalidPhoneNumberThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new SingleMessageRequest('', 'Hello', '137');
    }

    public function testInvalidMessageThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new SingleMessageRequest('255700000000', '', '137');
    }

    public function testInvalidSenderThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new SingleMessageRequest('255700000000', 'Hello', '');
    }
}
