<?php

declare(strict_types=1);

namespace NotifyAfrica\Sms;

use InvalidArgumentException;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

final class ClientConfig
{
    private const DEFAULT_TIMEOUT = 10.0;
    private const DEFAULT_CONNECT_TIMEOUT = 5.0;
    private const DEFAULT_BASE_URI = 'https://api.notifyafrica.com';

    private readonly string $apiToken;
    private readonly string $baseUri;
    private readonly float $timeout;
    private readonly float $connectTimeout;
    private readonly LoggerInterface $logger;

    public function __construct(
        #[\SensitiveParameter]
        string $apiToken,
        ?string $baseUri = null,
        ?float $timeout = null,
        ?float $connectTimeout = null,
        ?LoggerInterface $logger = null,
    ) {
        $this->apiToken = $this->sanitizeNonEmpty($apiToken, 'API token');
        $this->baseUri = $this->sanitizeBaseUri($baseUri ?? self::DEFAULT_BASE_URI);
        $this->timeout = $this->sanitizePositiveFloat($timeout ?? self::DEFAULT_TIMEOUT, 'timeout');
        $this->connectTimeout = $this->sanitizePositiveFloat($connectTimeout ?? self::DEFAULT_CONNECT_TIMEOUT, 'connect timeout');
        $this->logger = $logger ?? new NullLogger();
    }

    public function getApiToken(): string
    {
        return $this->apiToken;
    }

    public function getBaseUri(): string
    {
        return $this->baseUri;
    }

    public function getTimeout(): float
    {
        return $this->timeout;
    }

    public function getConnectTimeout(): float
    {
        return $this->connectTimeout;
    }

    public function getLogger(): LoggerInterface
    {
        return $this->logger;
    }

    private function sanitizeNonEmpty(string $value, string $field): string
    {
        $trimmed = \trim($value);

        if ($trimmed === '') {
            throw new InvalidArgumentException(\sprintf('%s must not be empty.', $field));
        }

        return $trimmed;
    }

    private function sanitizeBaseUri(string $baseUri): string
    {
        $trimmed = \rtrim($this->sanitizeNonEmpty($baseUri, 'Base URI'), '/');

        if (false === \filter_var($trimmed, FILTER_VALIDATE_URL)) {
            throw new InvalidArgumentException('Base URI must be a valid URL, including the scheme (http/https).');
        }

        return $trimmed;
    }

    private function sanitizePositiveFloat(float $value, string $field): float
    {
        if ($value <= 0.0) {
            throw new InvalidArgumentException(\sprintf('%s must be greater than zero.', \ucfirst($field)));
        }

        return $value;
    }
}
