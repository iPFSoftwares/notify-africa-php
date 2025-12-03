<?php

declare(strict_types=1);

use NotifyAfrica\Sms\ClientConfig;
use NotifyAfrica\Sms\NotifyAfricaClient;
use NotifyAfrica\Sms\Request\BatchMessageRequest;

require __DIR__ . '/../vendor/autoload.php';

$config = new ClientConfig(
    apiToken: getenv('NOTIFY_AFRICA_TOKEN') ?: 'replace-me',
    baseUri: getenv('NOTIFY_AFRICA_BASE_URI') ?: 'https://api.notifyafrica.com',
);

$client = new NotifyAfricaClient($config);

$response = $client->sendBatchMessages(
    new BatchMessageRequest(
        phoneNumbers: ['255763765548', '255689737839'],
        message: 'SDK batch message',
        senderId: '137',
    )
);

echo sprintf(
    "Batch %s processed %d entries\n",
    $response->getBatchId() ?? '[unknown]',
    count($response->getEntries()),
);
