<?php

declare(strict_types=1);

namespace NotifyAfrica\Sms\Response;

final class BatchMessageResponse extends ApiResponse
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

    public function getBatchId(): ?string
    {
        $data = $this->getData();

        return \is_string($data['batchId'] ?? null) ? $data['batchId'] : null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getEntries(): array
    {
        $data = $this->getData();

        $entries = $data['entries'] ?? [];

        if (!\is_array($entries)) {
            return [];
        }

        return \array_values(array_filter(
            $entries,
            static fn ($entry): bool => \is_array($entry),
        ));
    }
}
