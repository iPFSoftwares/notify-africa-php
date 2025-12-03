<?php

declare(strict_types=1);

namespace NotifyAfrica\Sms;

use GuzzleHttp\Client as GuzzleClient;
use NotifyAfrica\Sms\Exception\AuthenticationException;
use NotifyAfrica\Sms\Exception\HttpRequestException;
use NotifyAfrica\Sms\Exception\ValidationException;
use NotifyAfrica\Sms\Http\GuzzleHttpClient;
use NotifyAfrica\Sms\Http\HttpClientInterface;
use NotifyAfrica\Sms\Request\BatchMessageRequest;
use NotifyAfrica\Sms\Request\SingleMessageRequest;
use NotifyAfrica\Sms\Response\BatchMessageResponse;
use NotifyAfrica\Sms\Response\SingleMessageResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Log\LoggerInterface;

final class NotifyAfricaClient
{
    private const SINGLE_ENDPOINT = '/api/v1/api/messages/send';
    private const BATCH_ENDPOINT = '/api/v1/api/messages/batch';

    private readonly HttpClientInterface $httpClient;
    private readonly LoggerInterface $logger;

    public function __construct(
        private readonly ClientConfig $config,
        ?HttpClientInterface $httpClient = null,
        ?LoggerInterface $logger = null,
    ) {
        $this->httpClient = $httpClient ?? $this->createDefaultHttpClient();
        $this->logger = $logger ?? $config->getLogger();
    }

    public function sendSingleMessage(SingleMessageRequest $request): SingleMessageResponse
    {
        $payload = $this->sendJsonRequest(self::SINGLE_ENDPOINT, $request->toPayload());

        return SingleMessageResponse::fromPayload($payload);
    }

    public function sendBatchMessages(BatchMessageRequest $request): BatchMessageResponse
    {
        $payload = $this->sendJsonRequest(self::BATCH_ENDPOINT, $request->toPayload());

        return BatchMessageResponse::fromPayload($payload);
    }

    /**
     * @param array<string, mixed> $body
     *
     * @return array<string, mixed>
     */
    private function sendJsonRequest(string $endpoint, array $body): array
    {
        $uri = \sprintf('%s%s', $this->config->getBaseUri(), $endpoint);
        $options = [
            'headers' => $this->defaultHeaders(),
            'json' => $body,
            'timeout' => $this->config->getTimeout(),
            'connect_timeout' => $this->config->getConnectTimeout(),
            'http_errors' => false,
        ];

        $this->logger->info('Notify Africa request', [
            'endpoint' => $endpoint,
            'payload_keys' => \array_keys($body),
        ]);

        $response = $this->httpClient->request('POST', $uri, $options);

        $decoded = $this->decodeResponse($response);

        $this->assertSuccessfulResponse($response->getStatusCode(), $decoded, (string) $response->getBody());

        return $decoded;
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeResponse(ResponseInterface $response): array
    {
        $rawBody = (string) $response->getBody();

        try {
            $decoded = \json_decode($rawBody, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw HttpRequestException::fromResponse('Unable to parse API response.', $response->getStatusCode(), $rawBody, $exception);
        }

        if (!\is_array($decoded)) {
            throw HttpRequestException::fromResponse('API response must be a JSON object.', $response->getStatusCode(), $rawBody);
        }

        return $decoded;
    }

    /**
     * @param array<string, mixed> $decoded
     */
    private function assertSuccessfulResponse(int $httpStatusCode, array $decoded, string $rawBody): void
    {
        $status = \is_int($decoded['status'] ?? null) ? $decoded['status'] : $httpStatusCode;

        if ($httpStatusCode < 400 && $status < 400) {
            return;
        }

        $message = \is_string($decoded['message'] ?? null) ? $decoded['message'] : 'Notify Africa API error';
        $data = \is_array($decoded['data'] ?? null) ? $decoded['data'] : [];

        if ($httpStatusCode === 401 || $httpStatusCode === 403) {
            throw AuthenticationException::fromResponse($message, $httpStatusCode, $rawBody);
        }

        if ($httpStatusCode === 422 || $status === 422) {
            $errors = \is_array($data['errors'] ?? null) ? $data['errors'] : null;

            throw ValidationException::fromResponse($message, $httpStatusCode, $rawBody, $errors);
        }

        throw HttpRequestException::fromResponse($message, $httpStatusCode, $rawBody);
    }

    /**
     * @return array<string, string>
     */
    private function defaultHeaders(): array
    {
        return [
            'Authorization' => \sprintf('Bearer %s', $this->config->getApiToken()),
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];
    }

    private function createDefaultHttpClient(): HttpClientInterface
    {
        $guzzle = new GuzzleClient([
            'base_uri' => $this->config->getBaseUri(),
            'timeout' => $this->config->getTimeout(),
            'connect_timeout' => $this->config->getConnectTimeout(),
            'http_errors' => false,
        ]);

        return new GuzzleHttpClient($guzzle);
    }
}
