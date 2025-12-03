<?php

declare(strict_types=1);

namespace NotifyAfrica\Sms\Exception;

final class ValidationException extends NotifyAfricaException
{
    /**
     * @param array<string, mixed>|null $errors
     */
    public static function fromResponse(
        string $message,
        int $statusCode,
        ?string $responseBody = null,
        ?array $errors = null,
    ): self {
        if ($errors === null) {
            return new self($message, $statusCode, null, $statusCode, $responseBody);
        }

        try {
            $encodedErrors = \json_encode($errors, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            $encodedErrors = '[unserializable validation errors]';
        }

        return new self(\sprintf('%s: %s', $message, $encodedErrors), $statusCode, null, $statusCode, $responseBody);
    }
}
