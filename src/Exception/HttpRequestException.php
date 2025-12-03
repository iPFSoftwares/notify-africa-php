<?php

declare(strict_types=1);

namespace NotifyAfrica\Sms\Exception;

use Throwable;

final class HttpRequestException extends NotifyAfricaException
{
    public static function networkFailure(string $message, ?Throwable $previous = null): self
    {
        return new self($message, 0, $previous);
    }

    public static function fromResponse(
        string $message,
        int $statusCode,
        ?string $responseBody = null,
        ?Throwable $previous = null,
    ): self {
        return new self($message, $statusCode, $previous, $statusCode, $responseBody);
    }
}
