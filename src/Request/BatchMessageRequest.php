<?php

declare(strict_types=1);

namespace NotifyAfrica\Sms\Request;

use InvalidArgumentException;

final class BatchMessageRequest
{
    /**
     * @param array<int, string> $phoneNumbers
     */
    public function __construct(
        private readonly array $phoneNumbers,
        private readonly string $message,
        private readonly string $senderId,
    ) {
        $this->assertPhoneNumbers($phoneNumbers);
        $this->assertNotEmpty($message, 'message');
        $this->assertNotEmpty($senderId, 'sender ID');
    }

    /**
     * @return array<int, string>
     */
    public function getPhoneNumbers(): array
    {
        return $this->phoneNumbers;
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
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'phone_numbers' => $this->phoneNumbers,
            'message' => $this->message,
            'sender_id' => $this->senderId,
        ];
    }

    /**
     * @param array<int, string> $phoneNumbers
     */
    private function assertPhoneNumbers(array $phoneNumbers): void
    {
        if ($phoneNumbers === []) {
            throw new InvalidArgumentException('At least one phone number must be provided.');
        }

        foreach ($phoneNumbers as $index => $phoneNumber) {
            if (!\is_string($phoneNumber) || '' === \trim($phoneNumber)) {
                throw new InvalidArgumentException(\sprintf('Phone number at index %d must be a non-empty string.', $index));
            }
        }
    }

    private function assertNotEmpty(string $value, string $field): void
    {
        if ('' === \trim($value)) {
            throw new InvalidArgumentException(\sprintf('The %s must not be empty.', $field));
        }
    }
}
