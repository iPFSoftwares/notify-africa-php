<?php

declare(strict_types=1);

namespace NotifyAfrica\Sms\Test\Unit\Client;

use GuzzleHttp\Psr7\Utils;
use NotifyAfrica\Sms\ClientConfig;
use NotifyAfrica\Sms\Exception\AuthenticationException;
use NotifyAfrica\Sms\Exception\HttpRequestException;
use NotifyAfrica\Sms\Exception\ValidationException;
use NotifyAfrica\Sms\Http\HttpClientInterface;
use NotifyAfrica\Sms\NotifyAfricaClient;
use NotifyAfrica\Sms\Request\BatchMessageRequest;
use NotifyAfrica\Sms\Request\SingleMessageRequest;
use PHPUnit\Framework;
use Psr\Http\Message\ResponseInterface;

#[Framework\Attributes\CoversClass(NotifyAfricaClient::class)]
final class NotifyAfricaClientTest extends Framework\TestCase
{
    private ClientConfig $config;

    protected function setUp(): void
    {
        $this->config = new ClientConfig('token', 'https://example.com');
    }

    public function testSendSingleMessageParsesResponse(): void
    {
        $httpClient = $this->createHttpClientWithResponse(201, [
            'status' => 200,
            'message' => 'OK',
            'timestamp' => '2025-11-13T12:36:09.751Z',
            'path' => '/api/v1/api/messages/send',
            'data' => [
                'messageId' => '156023',
                'status' => 'PROCESSING',
            ],
        ]);

        $client = new NotifyAfricaClient($this->config, $httpClient);

        $response = $client->sendSingleMessage(new SingleMessageRequest('255689737459', 'Hello', '137'));

        self::assertSame('156023', $response->getMessageId());
        self::assertSame('PROCESSING', $response->getDeliveryStatus());
    }

    public function testSendBatchMessageParsesResponse(): void
    {
        $httpClient = $this->createHttpClientWithResponse(200, [
            'status' => 200,
            'message' => 'OK',
            'timestamp' => '2025-11-13T12:36:09.751Z',
            'path' => '/api/v1/api/messages/batch',
            'data' => [
                'batchId' => 'BATCH-1',
                'entries' => [
                    ['phoneNumber' => '255763765548', 'status' => 'SENT'],
                ],
            ],
        ]);

        $client = new NotifyAfricaClient($this->config, $httpClient);

        $response = $client->sendBatchMessages(new BatchMessageRequest(['255763765548'], 'test', '137'));

        self::assertSame('BATCH-1', $response->getBatchId());
        self::assertCount(1, $response->getEntries());
    }

    public function testAuthenticationErrorThrows(): void
    {
        $httpClient = $this->createHttpClientWithResponse(401, [
            'status' => 401,
            'message' => 'Unauthorized',
            'timestamp' => '2025-11-13T12:36:09.751Z',
            'path' => '/api/v1/api/messages/send',
            'data' => [],
        ]);

        $client = new NotifyAfricaClient($this->config, $httpClient);

        $this->expectException(AuthenticationException::class);

        $client->sendSingleMessage(new SingleMessageRequest('255689737459', 'Hello', '137'));
    }

    public function testValidationErrorThrows(): void
    {
        $httpClient = $this->createHttpClientWithResponse(422, [
            'status' => 422,
            'message' => 'Validation failed',
            'timestamp' => '2025-11-13T12:36:09.751Z',
            'path' => '/api/v1/api/messages/send',
            'data' => [
                'errors' => ['phone_number' => ['The phone_number field is required.']],
            ],
        ]);

        $client = new NotifyAfricaClient($this->config, $httpClient);

        $this->expectException(ValidationException::class);

        $client->sendSingleMessage(new SingleMessageRequest('255689737459', 'Hello', '137'));
    }

    public function testInvalidJsonThrowsHttpRequestException(): void
    {
        $response = $this->createMock(ResponseInterface::class);
        $response->method('getStatusCode')->willReturn(200);
        $response->method('getBody')->willReturn(Utils::streamFor('{invalid-json'));

        $httpClient = $this->createMock(HttpClientInterface::class);
        $httpClient->method('request')->willReturn($response);

        $client = new NotifyAfricaClient($this->config, $httpClient);

        $this->expectException(HttpRequestException::class);

        $client->sendSingleMessage(new SingleMessageRequest('255689737459', 'Hello', '137'));
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function createHttpClientWithResponse(int $statusCode, array $payload): HttpClientInterface
    {
        $response = $this->createMock(ResponseInterface::class);
        $response->method('getStatusCode')->willReturn($statusCode);
        $response->method('getBody')->willReturn(Utils::streamFor(\json_encode($payload, JSON_THROW_ON_ERROR)));

        $httpClient = $this->createMock(HttpClientInterface::class);
        $httpClient->method('request')->willReturn($response);

        return $httpClient;
    }
}
