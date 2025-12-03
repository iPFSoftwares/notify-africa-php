<?php

declare(strict_types=1);

use NotifyAfrica\Sms\ClientConfig;
use NotifyAfrica\Sms\NotifyAfricaClient;
use NotifyAfrica\Sms\Request\SingleMessageRequest;

require __DIR__ . '/../vendor/autoload.php';

$config = new ClientConfig(
    apiToken: getenv('NOTIFY_AFRICA_TOKEN') ?: 'replace-me',
    baseUri: getenv('NOTIFY_AFRICA_BASE_URI') ?: 'https://api.notifyafrica.com',
);

$client = new NotifyAfricaClient($config);

$response = $client->sendSingleMessage(
    new SingleMessageRequest(
        phoneNumber: '255689737459',
        message: 'Hello from SDK!',
        senderId: '137',
    )
);

echo sprintf(
    "Message %s is currently %s\n",
    $response->getMessageId() ?? '[unknown]',
    $response->getDeliveryStatus() ?? 'UNKNOWN',
);
