<?php

declare(strict_types=1);

namespace NotifyAfrica\Sms\Http;

use GuzzleHttp\ClientInterface as GuzzleClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use NotifyAfrica\Sms\Exception\HttpRequestException;
use Psr\Http\Message\ResponseInterface;

final class GuzzleHttpClient implements HttpClientInterface
{
    public function __construct(private readonly GuzzleClientInterface $client)
    {
    }

    /**
     * @param array<string, mixed> $options
     */
    public function request(string $method, string $uri, array $options = []): ResponseInterface
    {
        try {
            return $this->client->request($method, $uri, $options);
        } catch (GuzzleException $exception) {
            throw HttpRequestException::networkFailure($exception->getMessage(), $exception);
        }
    }
}
