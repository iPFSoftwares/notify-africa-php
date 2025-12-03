<?php

declare(strict_types=1);

namespace NotifyAfrica\Sms\Exception;

final class AuthenticationException extends NotifyAfricaException
{
    public static function fromResponse(string $message, int $statusCode, ?string $responseBody = null): self
    {
        return new self($message, $statusCode, null, $statusCode, $responseBody);
    }
}
