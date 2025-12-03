<?php

declare(strict_types=1);

namespace NotifyAfrica\Sms\Response;

final class SingleMessageResponse extends ApiResponse
{
    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): self
    {
        self::assertEnvelope($payload);

        /** @var array<string, mixed> $data */
        $data = $payload['data'];

        return new self(
            $payload['status'],
            $payload['message'],
            self::createTimestamp($payload['timestamp']),
            $payload['path'],
            $data,
            $payload,
        );
    }

    public function getMessageId(): ?string
    {
        $data = $this->getData();

        return \is_string($data['messageId'] ?? null) ? $data['messageId'] : null;
    }

    public function getDeliveryStatus(): ?string
    {
        $data = $this->getData();

        return \is_string($data['status'] ?? null) ? $data['status'] : null;
    }

    public function getRecipient(): ?string
    {
        $data = $this->getData();

        return \is_string($data['phoneNumber'] ?? null) ? $data['phoneNumber'] : null;
    }
}
