<?php

declare(strict_types=1);

namespace NotifyAfrica\Sms\Response;

use DateTimeImmutable;
use DateTimeInterface;
use InvalidArgumentException;

abstract class ApiResponse
{
    /**
     * @param array<string, mixed> $rawPayload
     * @param array<string, mixed> $data
     */
    final protected function __construct(
        private readonly int $status,
        private readonly string $message,
        private readonly DateTimeImmutable $timestamp,
        private readonly string $path,
        private readonly array $data,
        private readonly array $rawPayload,
    ) {
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getTimestamp(): DateTimeImmutable
    {
        return $this->timestamp;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    /**
     * @return array<string, mixed>
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * @return array<string, mixed>
     */
    public function getRawPayload(): array
    {
        return $this->rawPayload;
    }

    /**
     * @param array<string, mixed> $payload
     */
    final protected static function assertEnvelope(array $payload): void
    {
        foreach (['status', 'message', 'timestamp', 'path', 'data'] as $key) {
            if (!\array_key_exists($key, $payload)) {
                throw new InvalidArgumentException(\sprintf('Response payload is missing required key "%s".', $key));
            }
        }

        if (!\is_int($payload['status'])) {
            throw new InvalidArgumentException('Response status must be an integer.');
        }

        if (!\is_string($payload['message']) || $payload['message'] === '') {
            throw new InvalidArgumentException('Response message must be a non-empty string.');
        }

        if (!\is_string($payload['timestamp']) || $payload['timestamp'] === '') {
            throw new InvalidArgumentException('Response timestamp must be a non-empty string.');
        }

        if (!\is_string($payload['path']) || $payload['path'] === '') {
            throw new InvalidArgumentException('Response path must be a non-empty string.');
        }

        if (!\is_array($payload['data'])) {
            throw new InvalidArgumentException('Response data must be an array.');
        }
    }

    protected static function createTimestamp(string $value): DateTimeImmutable
    {
        $timestamp = DateTimeImmutable::createFromFormat(DateTimeInterface::ATOM, $value);

        if ($timestamp === false) {
            try {
                return new DateTimeImmutable($value);
            } catch (\Exception $exception) {
                throw new InvalidArgumentException('Response timestamp must be a valid date-time string.', 0, $exception);
            }
        }

        return $timestamp;
    }
}
