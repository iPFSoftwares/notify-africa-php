<?php

declare(strict_types=1);

namespace NotifyAfrica\Sms\Request;

use InvalidArgumentException;

final class SingleMessageRequest
{
    public function __construct(
        private readonly string $phoneNumber,
        private readonly string $message,
        private readonly string $senderId,
    ) {
        $this->assertNotEmpty($phoneNumber, 'phone number');
        $this->assertNotEmpty($message, 'message');
        $this->assertNotEmpty($senderId, 'sender ID');
    }

    public function getPhoneNumber(): string
    {
        return $this->phoneNumber;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getSenderId(): string
    {
        return $this->senderId;
    }

    /**
     * @return array<string, string>
     */
    public function toPayload(): array
    {
        return [
            'phone_number' => $this->phoneNumber,
            'message' => $this->message,
            'sender_id' => $this->senderId,
        ];
    }

    private function assertNotEmpty(string $value, string $field): void
    {
        if ('' === \trim($value)) {
            throw new InvalidArgumentException(\sprintf('The %s must not be empty.', $field));
        }
    }
}
